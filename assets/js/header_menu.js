/**
 * header_menu.js
 * ヘッダー：全メニュー制御（SP ハンバーガー／アコーディオン／PC ドロップダウン／スクロール追従）
 *
 * ※ common.js はリンクアイコン付与専用。メニュー関連の処理はこのファイルのみ。
 */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    // --------------------------------------------------
    // 要素取得
    // --------------------------------------------------
    var header      = document.getElementById('js-header');
    var hamburger   = document.querySelector('.js-hamburger');
    var nav         = document.getElementById('js-nav');
    if (!header || !hamburger || !nav) return;

    var navClose    = nav.querySelector('.js-nav-close');
    var mq          = window.matchMedia('(max-width: 1259px)');
    var navToggles  = Array.prototype.slice.call(nav.querySelectorAll('.js-nav-toggle'));
    var dropdownToggles = Array.prototype.slice.call(document.querySelectorAll('.js-dropdown-toggle'));

    // --------------------------------------------------
    // [1] ヘッダー固定 & スクロール追従
    // --------------------------------------------------
    header.classList.add('is-fixed');

    window.addEventListener('scroll', function () {
      if (window.scrollY > 10) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    });

    // --------------------------------------------------
    // [2] SP ハンバーガーメニュー開閉
    // --------------------------------------------------
    function closeAllAccordions() {
      navToggles.forEach(function (btn) {
        btn.classList.remove('is-active');
        btn.setAttribute('aria-expanded', 'false');
        var item     = btn.closest('.nav__item');
        var dropdown = item ? item.querySelector('.dropdown') : null;
        if (dropdown) dropdown.classList.remove('is-open');
      });
    }

    function closeMenu() {
      hamburger.classList.remove('is-active');
      hamburger.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      document.body.classList.remove('is-open');
      closeAllAccordions();
    }

    function openMenu() {
      hamburger.classList.add('is-active');
      hamburger.setAttribute('aria-expanded', 'true');
      nav.classList.add('is-open');
      document.body.classList.add('is-open');
    }

    hamburger.addEventListener('click', function () {
      nav.classList.contains('is-open') ? closeMenu() : openMenu();
    });

    if (navClose) {
      navClose.addEventListener('click', function () {
        closeMenu();
        hamburger.focus();
      });
    }

    // --------------------------------------------------
    // [3] SP アコーディオン（nav__toggle：取扱業務 / センター友の会）
    // --------------------------------------------------
    navToggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item     = btn.closest('.nav__item');
        var dropdown = item ? item.querySelector('.dropdown') : null;
        if (!dropdown) return;

        var willOpen = !dropdown.classList.contains('is-open');
        closeAllAccordions();

        if (willOpen) {
          btn.classList.add('is-active');
          btn.setAttribute('aria-expanded', 'true');
          dropdown.classList.add('is-open');
        }
      });
    });

    // --------------------------------------------------
    // [4] SP 入れ子ナビ開閉（dropdown__toggle：h4 のある service 記事）
    // --------------------------------------------------
    dropdownToggles.forEach(function (toggle) {
      toggle.addEventListener('click', function () {
        var parentItem = toggle.closest('.dropdown__item');
        if (!parentItem) return;
        var subList = parentItem.querySelector('.dropdown__sub-list');
        if (!subList) return;

        var isOpen = subList.classList.toggle('is-open');
        toggle.classList.toggle('is-active', isOpen);
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });

    // --------------------------------------------------
    // [5] PC ドロップダウン（hover + ホバー領域拡張）
    // --------------------------------------------------
    var navItems = document.querySelectorAll('.nav__item');

    navItems.forEach(function (item) {
      var dropdown = item.querySelector('.dropdown');
      if (!dropdown) return;

      var closeTimer = null;

      function openDropdown() {
        if (mq.matches) return; // SP/Tablet はアコーディオンで制御するため除外
        clearTimeout(closeTimer);
        document.body.classList.add('is-open');
        dropdown.classList.add('is-open');
      }

      function scheduleCloseDropdown() {
        if (mq.matches) return;
        clearTimeout(closeTimer);
        closeTimer = setTimeout(function () {
          document.body.classList.remove('is-open');
          dropdown.classList.remove('is-open');
        }, 150);
      }

      item.addEventListener('mouseenter', openDropdown);
      item.addEventListener('mouseleave', scheduleCloseDropdown);
      dropdown.addEventListener('mouseenter', openDropdown);
      dropdown.addEventListener('mouseleave', scheduleCloseDropdown);
    });

    // --------------------------------------------------
    // [6] メニュー外クリックで閉じる（SP のみ）
    // --------------------------------------------------
    document.addEventListener('click', function (e) {
      if (!mq.matches) return;
      if (!nav.classList.contains('is-open')) return;
      if (nav.contains(e.target) || hamburger.contains(e.target)) return;
      closeMenu();
    });

    // --------------------------------------------------
    // [7] Esc キーで閉じる
    // --------------------------------------------------
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        closeMenu();
        hamburger.focus();
      }
    });

    // --------------------------------------------------
    // [8] ナビ内リンクをタップしたらメニューを閉じる（SP のみ）
    // --------------------------------------------------
    nav.querySelectorAll('.nav__link, .dropdown__link, .dropdown__btn, .nav__utils-btn, .nav__panel-btn').forEach(function (link) {
      link.addEventListener('click', function () {
        if (mq.matches) closeMenu();
      });
    });

    // --------------------------------------------------
    // [9] PC 幅へリサイズ時に開閉状態をリセット
    // --------------------------------------------------
    var handleBreakpointChange = function (e) {
      if (!e.matches) closeMenu();
    };
    if (mq.addEventListener) {
      mq.addEventListener('change', handleBreakpointChange);
    } else if (mq.addListener) {
      mq.addListener(handleBreakpointChange); // Safari 旧バージョン対応
    }

  });
})();