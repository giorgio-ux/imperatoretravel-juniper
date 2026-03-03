(function(){
  function qs(sel, ctx){ return (ctx||document).querySelector(sel); }
  function qsa(sel, ctx){ return Array.prototype.slice.call((ctx||document).querySelectorAll(sel)); }

  function buildUrl(base){
    var b = (base || '').trim();
    if(!b) return '';
    // Keep any existing querystring; otherwise add.
    var hasQ = b.indexOf('?') !== -1;
    var join = hasQ ? '&' : '?';
    // Force Italian locale params (can be removed if not needed)
    return b + join + 'culture=it&idioma=it';
  }

  function initModal(opts){
    var modal = qs(opts.modalSelector);
    if(!modal) return null;

    var dialog = qs('.imp-login-dialog', modal);
    var base = modal.getAttribute(opts.baseAttr) || modal.getAttribute('data-login-base') || '';

    var lastFocus = null;

    function open(){
      lastFocus = document.activeElement;
      modal.classList.add('active');
      modal.setAttribute('aria-hidden','false');
      document.documentElement.classList.add('imp-modal-open');
      document.body.classList.add('imp-modal-open');

      // Auto redirect after premium animation delay (>= 1.5s as requested)
      if (modal.__impTimer) { clearTimeout(modal.__impTimer); }
      modal.__impTimer = setTimeout(function(){
        window.location.href = buildUrl(base);
      }, opts.autoRedirectMs);

      var closeBtn = qs('.imp-login-close', modal);
      if(closeBtn) closeBtn.focus();
    }

    function close(){
      modal.classList.remove('active');
      modal.setAttribute('aria-hidden','true');
      document.documentElement.classList.remove('imp-modal-open');
      document.body.classList.remove('imp-modal-open');
      if (modal.__impTimer) { clearTimeout(modal.__impTimer); modal.__impTimer = null; }
      if(lastFocus && lastFocus.focus) lastFocus.focus();
    }

    // Continue button
    var cont = qs(opts.continueSelector, modal);
    if(cont){
      cont.addEventListener('click', function(e){
        e.preventDefault();
        window.location.href = buildUrl(base);
      });
    }

    // Close (overlay, X, cancel)
    qsa(opts.closeSelector, modal).forEach(function(el){
      el.addEventListener('click', function(e){
        e.preventDefault();
        close();
      });
    });

    // ESC closes
    document.addEventListener('keydown', function(e){
      if(!modal.classList.contains('active')) return;
      if(e.key === 'Escape'){
        e.preventDefault();
        close();
      }
    });

    // Focus trap
    document.addEventListener('keydown', function(e){
      if(!modal.classList.contains('active')) return;
      if(e.key !== 'Tab') return;
      var focusables = qsa('button,[href],input,select,textarea,[tabindex]:not([tabindex="-1"])', dialog)
        .filter(function(el){ return !el.disabled && el.offsetParent !== null; });
      if(!focusables.length) return;
      var first = focusables[0];
      var last = focusables[focusables.length - 1];
      if(e.shiftKey && document.activeElement === first){
        e.preventDefault();
        last.focus();
      } else if(!e.shiftKey && document.activeElement === last){
        e.preventDefault();
        first.focus();
      }
    });

    return { open: open, close: close, modal: modal };
  }

  function init(){
    var login = initModal({
      modalSelector: '#imp-login-modal',
      baseAttr: 'data-login-base',
      continueSelector: '[data-imp-login-continue]',
      closeSelector: '[data-imp-login-close]',
      autoRedirectMs: 1500
    });

    var register = initModal({
      modalSelector: '#imp-register-modal',
      baseAttr: 'data-register-base',
      continueSelector: '[data-imp-register-continue]',
      closeSelector: '[data-imp-register-close]',
      autoRedirectMs: 1500
    });

    // Triggers (Kadence-friendly): wrapper classes are common
    document.addEventListener('click', function(e){
      // Login triggers
      var loginTrigger = e.target.closest ? e.target.closest('[data-imp-login-trigger],.imp-login-trigger') : null;
      if(loginTrigger && login){
        if(loginTrigger.hasAttribute && loginTrigger.hasAttribute('data-imp-login-close')) return;
        e.preventDefault();
        login.open();
        return;
      }

      // Register triggers
      var regTrigger = e.target.closest ? e.target.closest('[data-imp-register-trigger],.imp-register-trigger') : null;
      if(regTrigger && register){
        if(regTrigger.hasAttribute && regTrigger.hasAttribute('data-imp-register-close')) return;
        e.preventDefault();
        register.open();
        return;
      }

      // Backward-compatible heuristics: if a link directly points to Juniper login/agency pages.
      var a = e.target.closest ? e.target.closest('a') : null;
      if(!a) return;
      var href = (a.getAttribute('href') || '').toLowerCase();

      if(login && href.indexOf('juniperbetemp.com/login') !== -1){
        e.preventDefault();
        login.open();
        return;
      }
      if(register && href.indexOf('juniperbetemp.com/users/agency.aspx') !== -1){
        e.preventDefault();
        register.open();
        return;
      }
    }, true);
  }

  if(document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();