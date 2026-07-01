//executar quando o documento html for completamente carregado
document.addEventListener('DOMContentLoaded', function () {

  //receber o seletor calendar do atributo id
  var calendarEl = document.getElementById('calendar');

  //instanciar fullcalendar e atribuir a variavel calendar
  var calendar = new FullCalendar.Calendar(calendarEl, {

    //criar o cabeçalho do calendário
    headerToolbar: {
      left: 'prev,next today',
      center: 'title',
      right: 'dayGridMonth,timeGridWeek,timeGridDay'
    },

    //definir o idioma usado no calendário
    locale: 'pt-br',

    //definir a data inicial
    //initialDate: '2023-01-12',
    initialDate: '2026-01-28',

    //permitir clicar nos nomes dos dias da semana
    navLinks: true,

    //permitir clicar e arrastar o mouse sobre um ou vários dias no calendário
    selectable: true,

    //indicar visualmente a área que será selecionada antes que o usuário solte o botao do mouse para confirmar a seleção
    selectMirror: true,

    //permitir arrastar e redimensionar os eventos diretamente no calendário
    editable: true,

    //numero máximo de eventos em um determinado dia, se for true, o numero de eventos será limitado á altura da célula do dia
    dayMaxEvents: true,

    //buscar os eventos do banco
    events: 'public/listas/listaAgendas.php',

    //formato do horário do evento (24h)
    eventTimeFormat: {
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    },

    //formato do horário da lateral (week/day)
    slotLabelFormat: {
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    },

    //horário mínimo e máximo exibido
    slotMinTime: '07:00:00',
    slotMaxTime: '22:00:00',

    //personalizar como o evento aparece na tela
    eventContent: function (arg) {

      let inicio = arg.event.start.toLocaleTimeString('pt-BR', {
        hour: '2-digit',
        minute: '2-digit'
      });

      return {
        html: `
            <div class="fc-event-custom">
                <span class="fc-dot"></span>
                <span class="fc-time">${inicio}</span>
                <span class="fc-title">${arg.event.title}</span>
            </div>
        `
      };
    },

    // identificar o clique do usuario sobre o evento
    eventClick: function (info) {

      // receber seletor da janela modal
      const modalVis = document.getElementById("visualizarModal");

      // Só executa se o modal de visualização existir no seu HTML
      if (modalVis) {
        const visualizarModal = new bootstrap.Modal(modalVis);

        if (document.getElementById("visualizar_id"))
          document.getElementById("visualizar_id").innerText = info.event.id;

        if (document.getElementById("clienteagendada"))
          document.getElementById("clienteagendada").innerText = info.event.extendedProps.cliente || '';

        if (document.getElementById("servicoagendado"))
          document.getElementById("servicoagendado").innerText = info.event.extendedProps.servico || '';

        if (document.getElementById("inicio"))
          document.getElementById("inicio").innerText = info.event.start.toLocaleString('pt-BR');

        if (document.getElementById("fim"))
          document.getElementById("fim").innerText = info.event.end ? info.event.end.toLocaleString('pt-BR') : "";

        // mostrar editar e cancelar somente ao clicar em evento existente
        if (document.getElementById("btnEditarHorario"))
          document.getElementById("btnEditarHorario").style.display = "inline-block";

        if (document.getElementById("btnCancelarHorario"))
          document.getElementById("btnCancelarHorario").style.display = "inline-block";

        visualizarModal.show();
      }
    },

    // quando o usuario clica em um dia ou horário vazio do calendário
    select: function (info) {

      // receber seletor da janela modal cadastrar que já está no seu calendario.php
      const modalCad = document.getElementById("cadastrarModal");

      if (modalCad) {
        const cadastrarModal = new bootstrap.Modal(modalCad);

        // Limpa o formulário antes de abrir (resolve o problema de manter os dados antigos)
        const form = document.getElementById("formAgendamento");
        if (form) form.reset();

        // esconder editar e cancelar ao cadastrar novo horário
        if (document.getElementById("btnEditarHorario"))
          document.getElementById("btnEditarHorario").style.display = "none";

        if (document.getElementById("btnCancelarHorario"))
          document.getElementById("btnCancelarHorario").style.display = "none";

        // ADICIONADO: CAPTURAR A DATA CLICADA (YYYY-MM-DD)
        // A data NÃO aparece pro usuário, vai em input hidden
        const inputData = document.getElementById("data_cad");
        if (inputData) {
          inputData.value = info.startStr;
        }

        // --- AJUSTE PARA PEGAR APENAS O HORÁRIO (TIME) ---
        let data = new Date(info.start);

        // Extrai hora e minutos (Ex: 08:00)
        let horas = String(data.getHours()).padStart(2, '0');
        let minutos = String(data.getMinutes()).padStart(2, '0');
        let horarioFormatado = horas + ":" + minutos;

        // Define o fim como 1 hora depois
        let dataFim = new Date(data);
        dataFim.setHours(dataFim.getHours() + 1);

        let horasFim = String(dataFim.getHours()).padStart(2, '0');
        let minutosFim = String(dataFim.getMinutes()).padStart(2, '0');
        let horarioFimFormatado = horasFim + ":" + minutosFim;

        // Preenche os inputs do seu formulário usando os IDs que estão no seu calendario.php
        const inputInicio = document.getElementById("inicio_cad");
        const inputFim = document.getElementById("fim_cad");

        if (inputInicio) inputInicio.value = horarioFormatado;
        if (inputFim) inputFim.value = horarioFimFormatado;

        // abrir a janela modal cadastrar
        cadastrarModal.show();
      }
    }

  });

  calendar.render();
});
