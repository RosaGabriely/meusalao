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
    events: '/meusalao/views/agendas/listaagenda.php',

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

    let cliente = arg.event.extendedProps.cliente;
    let servico = arg.event.extendedProps.servico;

    return {
        html: `
        <div class="cal-card status-${arg.event.extendedProps.status}">
            
            <div class="info">
                <div class="name">${cliente}</div>
                <div class="service">${servico}</div>
            </div>

            <div class="dot"></div>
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

  }); //fecha o full calendar

  calendar.render();
}); //fecha o document.addEventListener

//prepara o formulário para edição, ela le oque esta escrito no modal de visualização e guarda na memória
// function irParaEdicao() {
//   //
//   const id = document.getElementById("visualizar_id").innerText;
//   const cliente = document.getElementById("clienteagendada").innerText;
//   const servico = document.getElementById("servicoagendado").innerText;

// //fecha o modal de visualização
//   const modalVis = bootstrap.Modal.getInstance(document.getElementById('visualizarModal'));
//     if (modalVis) modalVis.hide();

//     document.getElementById("idagendamentos").value = id;
//     document.getElementsByName("clienteagendada")[0].value = cliente;
//     document.getElementsByName("servicoagendado")[0].value = servico;

//     // Altera o título para o usuário saber que está editando
//     document.getElementById("cadastrarModalLabel").innerText = "Editar/Reagendar Horário";

//     // Abre o modal de cadastro/edição
//     const modalCad = new bootstrap.Modal(document.getElementById('cadastrarModal'));
//     modalCad.show();
// }

// 2. Função de CANCELAR com a locica de Reagendamento
// function cancelarAgendamento() {
//     const id = document.getElementById("visualizar_id").innerText;

//     if (confirm("Deseja realmente cancelar este horário?")) {
//         if (confirm("Deseja reagendar o horário?")) {
//             irParaEdicao(); // Abre a tela de edição
//         } else {
//             // Redireciona para o PHP de exclusão
//             window.location.href = "/projRosa/includes/acoes/agendamentos/excluirAgendamento.php?id=" + id;
//         }
//     }
// }

function irParaEdicao() {
  const id = document.getElementById("visualizar_id").innerText;

  if (confirm("Deseja realmente editar este horário?")) {
    if (confirm("Deseja reagendar para outro dia?")) {

      const cliente = document.getElementById("clienteagendada").innerText;
      const servico = document.getElementById("servicoagendado").innerText;

      //fecha o modal atual
      bootstrap.Modal.getInstance(document.getElementById('visualizarModal')).hide();

      //preenche o modal de cadastro apenas com nome e servico
      document.getElementById("idagendamentos").value = id;
      document.querySelector('input[name="clienteagendada"]').value = cliente;
      document.querySelector('input[name="servicoagendado"]').value = servico;

      //limpa as campos de data e hora p ser obrigado a escolher novamente
      document.getElementById("data_cad").value = "";
      document.getElementById("inicio_cad").value = "";

      document.getElementById("cadastrarModalLabel").innerText = "Reagendamento: Escolha nova data/hora:";

      alert("Por favor, agora clique no NOVO DIA e horário desejado no calendário!");
      //o modal de cadastro n vai abrir sozinho, o usuario clica no calendário, e a função 'select' do FullCalendar abrirá o modal com os dados já lá
    } else {
      const modalVis = bootstrap.Modal.getInstance(document.getElementById('visualizarModal'));
      if (modalVis) modalVis.hide();

      document.getElementById("idagendamentos").value = id;
      
      //preenche o select do cliente
      const selectCliente = document.getElementById("cliente_select");
      if (selectCliente) {
        selectCliente.value = cliente;
      }
      
      //preenche o select do serviço
      const selectServico = document.getElementById("servico_select");
      if (selectServico) {
         // O JS seleciona automaticamente a opção que tem o mesmo nome
        selectServico.value = servico;
      }

      // Aqui você NÃO limpa a data/hora, pois o usuário quer manter a mesma
      document.getElementById("cadastrarModalLabel").innerText = "Editar Informações";

      const modalCad = new bootstrap.Modal(document.getElementById('cadastrarModal'));
      modalCad.show();
    }
  }
}

function cancelarAgendamento() {
  const id = document.getElementById("visualizar_id").innerText;

  // Pergunta se tem certeza, para não apagar sem querer
  if (confirm("Tem certeza que deseja EXCLUIR este agendamento definitivamente?")) {

    // Redireciona direto para o arquivo PHP de exclusão passando o ID
    window.location.href = "/meusalao/actions/agendamentos/excluirAgendamento.php?id=" + id;
  }
}

//Função de HORÁRIO CONCLUÍDO
function concluirAgendamento() {
  const id = document.getElementById("visualizar_id").innerText;

  if (confirm("Confirmar conclusão deste atendimento?")) {
    // Redireciona para um PHP que marca como concluído
    window.location.href = "/meusalao/actions/agendamentos/concluirAgendamento.php?id=" + id;
  }
}