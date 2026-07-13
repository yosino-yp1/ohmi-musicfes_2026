/**
 * home-slider.js
 * トップページ Hero スライダー：自動切替 + 丸型プログレスバー同期
 *
 * - 5秒ごとに自動でスライドを切り替える
 * - スライド上部の丸いプログレスバー（SVG circle の stroke-dashoffset）を
 *   経過時間に同期させてアニメーションさせる
 * - ユーザーがプログレスボタンを操作したら一時停止 → 再開
 * - aria-hidden / aria-live で状態を通知する
 */
(function () {
  'use strict';

  var AUTOPLAY_MS = 5000;
  var RESUME_DELAY_MS = 5000; // 操作後、この時間で自動再生を再開
  var CIRCLE_CIRCUMFERENCE = 106.8; // 2 * π * r(17)

  document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('.js-hero-slider');
    if (!root) return;

    var slides = Array.prototype.slice.call(root.querySelectorAll('.hero__slide'));
    var progressBtns = Array.prototype.slice.call(root.querySelectorAll('.js-hero-progress-btn'));
    var liveRegion = root.querySelector('.js-hero-live');

    if (slides.length === 0 || progressBtns.length === 0) return;

    var currentIndex = 0;
    var isPaused = false;
    var startTime = null;
    var rafId = null;
    var resumeTimerId = null;

    function getRing(btn) {
      return btn.querySelector('.js-hero-progress-ring');
    }

    function setActiveSlide(index) {
      slides.forEach(function (slide, i) {
        var active = i === index;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });

      progressBtns.forEach(function (btn, i) {
        var active = i === index;
        btn.classList.toggle('is-active', active);
        var ring = getRing(btn);
        if (!active) {
          // 未到達スライドのリングはリセット、既に通過したスライドは満タン表示
          ring.style.transition = 'none';
          ring.style.strokeDashoffset = i < index ? '0' : String(CIRCLE_CIRCUMFERENCE);
        }
      });

      if (liveRegion) {
        var title = slides[index].querySelector('.hero__catch');
        liveRegion.textContent = 'スライド ' + (index + 1) + ' / ' + slides.length +
          (title ? '：' + title.textContent.trim() : '');
      }

      currentIndex = index;
    }

    function tick(timestamp) {
      if (isPaused) return;
      if (startTime === null) startTime = timestamp;

      var elapsed = timestamp - startTime;
      var progress = Math.min(elapsed / AUTOPLAY_MS, 1);
      var ring = getRing(progressBtns[currentIndex]);

      ring.style.transition = 'none';
      ring.style.strokeDashoffset = String(CIRCLE_CIRCUMFERENCE * (1 - progress));

      if (progress >= 1) {
        var nextIndex = (currentIndex + 1) % slides.length;
        setActiveSlide(nextIndex);
        startTime = timestamp;
      }

      rafId = window.requestAnimationFrame(tick);
    }

    function play() {
      isPaused = false;
      startTime = null;
      if (rafId === null) {
        rafId = window.requestAnimationFrame(tick);
      }
    }

    function pause() {
      isPaused = true;
      if (rafId !== null) {
        window.cancelAnimationFrame(rafId);
        rafId = null;
      }
    }

    function pauseThenResume() {
      pause();
      if (resumeTimerId) window.clearTimeout(resumeTimerId);
      resumeTimerId = window.setTimeout(function () {
        setActiveSlide(currentIndex); // リング状態を現在スライドへ揃えてから再開
        play();
      }, RESUME_DELAY_MS);
    }

    progressBtns.forEach(function (btn, i) {
      btn.addEventListener('click', function () {
        pauseThenResume();
        setActiveSlide(i);
      });
    });

    // タブが非表示のときは自動切替を止める（無駄な処理を防ぐ）
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        pause();
      } else if (!resumeTimerId) {
        play();
      }
    });

    // prefers-reduced-motion の場合は自動切替を行わない
    var prefersReducedMotion = window.matchMedia &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    setActiveSlide(0);

    if (!prefersReducedMotion) {
      play();
    }
  });
})();
