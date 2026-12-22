/**
 * Postal Advocacia — scripts principais
 * - Revela elementos com animação leve ao entrar na viewport
 * - Botão "voltar ao topo"
 * - Fecha o menu mobile ao clicar em um link
 * - Validação e envio assíncrono do formulário de contato
 */
(function () {
  'use strict';

  // Revelação de elementos ao rolar a página
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && reveals.length) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });
    reveals.forEach(function (el) { observer.observe(el); });

    // Rede de segurança: garante que nenhum elemento fique invisível
    // caso o observer não dispare (ex.: redimensionamentos atípicos).
    window.addEventListener('load', function () {
      setTimeout(function () {
        reveals.forEach(function (el) { el.classList.add('is-visible'); });
        observer.disconnect();
      }, 2500);
    });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // Botão voltar ao topo
  var btnTopo = document.getElementById('btnTopo');
  if (btnTopo) {
    window.addEventListener('scroll', function () {
      btnTopo.classList.toggle('show', window.scrollY > 400);
    });
    btnTopo.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Fecha o menu colapsado (mobile) ao clicar em um item
  var menu = document.getElementById('menuPrincipal');
  if (menu) {
    menu.querySelectorAll('.nav-link, .dropdown-item').forEach(function (link) {
      link.addEventListener('click', function () {
        if (menu.classList.contains('show') && window.innerWidth < 992) {
          var collapse = bootstrap.Collapse.getOrCreateInstance(menu);
          collapse.hide();
        }
      });
    });
  }

  // Sombra na navbar ao rolar
  var navbar = document.querySelector('.site-header .navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('shadow', window.scrollY > 10);
    });
  }

  // Formulário de contato
  var form = document.getElementById('formContato');
  if (form) {
    var feedback = document.getElementById('formFeedback');
    form.addEventListener('submit', function (e) {
      e.preventDefault();

      if (!form.checkValidity()) {
        e.stopPropagation();
        form.classList.add('was-validated');
        return;
      }

      var btn = form.querySelector('button[type="submit"]');
      var btnTextoOriginal = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

      fetch('php/enviar-contato.php', {
        method: 'POST',
        body: new FormData(form)
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          feedback.classList.remove('d-none', 'alert-danger', 'alert-success');
          if (data.sucesso) {
            feedback.classList.add('alert-success');
            feedback.textContent = data.mensagem || 'Mensagem enviada com sucesso! Em breve entraremos em contato.';
            form.reset();
            form.classList.remove('was-validated');
          } else {
            feedback.classList.add('alert-danger');
            feedback.textContent = data.mensagem || 'Não foi possível enviar sua mensagem. Tente novamente ou fale pelo WhatsApp.';
          }
        })
        .catch(function () {
          feedback.classList.remove('d-none', 'alert-success');
          feedback.classList.add('alert-danger');
          feedback.textContent = 'Erro ao enviar. Verifique sua conexão ou fale conosco pelo WhatsApp.';
        })
        .finally(function () {
          btn.disabled = false;
          btn.innerHTML = btnTextoOriginal;
        });
    });
  }
})();
