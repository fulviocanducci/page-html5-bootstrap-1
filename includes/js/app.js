$(function () {
  var sidebarElement = document.getElementById('sidebarMenu');
  var sidebarInstance = sidebarElement ? bootstrap.Offcanvas.getOrCreateInstance(sidebarElement) : null;

  $('.js-nav-link').on('click', function () {
    $('.js-nav-link').removeClass('active');
    $(this).addClass('active');

    if (window.innerWidth < 992 && sidebarInstance) {
      sidebarInstance.hide();
    }
  });

  $('#form-cadastro').on('submit', function (e) {
    e.preventDefault();
    var nome = $('#nome').val().trim();

    if (!nome) {
      $('#nome').trigger('focus');
      return;
    }

    $('#mensagem').text('Cadastro salvo com sucesso: ' + nome).fadeIn(150);
    this.reset();
  });
});
