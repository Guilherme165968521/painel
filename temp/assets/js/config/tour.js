(function (global, factory) {
  if (typeof define === "function" && define.amd) {
    define('/config/tour', ['Config'], factory);
  } else if (typeof exports !== "undefined") {
    factory(require('Config'));
  } else {
    var mod = {
      exports: {}
    };
    factory(global.Config);
    global.configTour = mod.exports;
  }
})(this, function (_Config) {
  'use strict';

  (0, _Config.set)('tour', {
    steps: [{
      element: '#expiracaoData',
      position: 'right',
      intro: 'Data de vencimento <p class=\'content\'>Essa é sua data de vencimento, anote bem o dia de pagamento da sua lista. Evite deixar de assistir seus conteúdos preferidos</p>'
    }, {
      element: '#encurtadolink',
     intro: 'Sua lista encurtada <p class=\'content\'>Com esse link você consegue assistir seus programas preferidos em aplicativos como: Perfect Player, extreme iptv e outros.</p>'
    }, {
      element: '#epgurl',
      position: 'left',
      intro: 'Guia de programação <p class=\'content\'>Com esse link você consegue acessar todo o guia de programação em diferentes aplicativos como: Perfect Player, extreme iptv e outros.</p>'
    }, {
      element: '#apps',
      position: 'left',
      intro: 'Sessão de aplicativo <p class=\'content\'>Aqui você encontra o app do seu gosto. São diversos apps disponível, desde a versão mobile até a windows.</p>'
    }, {
      element: '#navSair',
      position: 'left',
      intro: 'Finalizar sessão <p class=\'content\'>Clicando no botão SAIR, você finaliza a sessão.</p>'
    }],
    skipLabel: '<i class=\'wb-close\'></i>',
    doneLabel: '<i class=\'wb-close\'></i>',
    nextLabel: 'Próximo <i class=\'wb-chevron-right-mini\'></i>',
    prevLabel: '<i class=\'wb-chevron-left-mini\'></i>Anterior',
    showBullets: false
  });
});