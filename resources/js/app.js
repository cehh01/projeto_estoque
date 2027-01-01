import $ from 'jquery';

window.$ = window.jQuery = $;

import { Modal, Toast } from 'bootstrap';
import toastr from 'toastr';

$.fn.modal = Modal.jQueryInterface;

toastr.options.toastClass = 'toastr';
window.toastr = toastr;

$(document).on('ajaxStart ajaxStop', function (event) {
    $('#Modal [type="submit"]').prop('disabled', event.type === 'ajaxStart');
});

$(document).on('ajaxError', function (event, resposta) {
    if (resposta.status !== 422) {
        toastr.error('Não foi possível concluir. Tente novamente.', 'Atenção');
        return;
    }

    toastr.error('Erro de Validação!', 'Atenção');
    $('#Modal .is-invalid').removeClass('is-invalid');

    $.each(resposta.responseJSON.errors, function (campo, mensagens) {
        $(`#Modal [name="${campo}"]`).addClass('is-invalid');
        $(`#erro-${campo}`).text(mensagens[0]);
    });
});

import DataTable from 'datatables.net-bs5';
import 'datatables.net-buttons-bs5';

DataTable.use($);

DataTable.util.object.assignDeep(DataTable.defaults, {
    language: {
        emptyTable: 'Nenhum registro encontrado',
        zeroRecords: 'Nenhum registro encontrado',
        info: 'Mostrando de _START_ até _END_ de _TOTAL_ registros',
        infoEmpty: 'Mostrando 0 até 0 de 0 registros',
        infoFiltered: '(Filtrados de _MAX_ registros)',
        lengthLabels: { '-1': 'Todos' },
        lengthMenu: '_MENU_ registros por página',
        loadingRecords: 'Carregando...',
        search: 'Pesquisar:',
        thousands: '.',
        aria: {
            orderable: ': Ativar para ordenar',
            orderableRemove: ': Ativar para remover a ordenação',
            orderableReverse: ': Ativar para inverter a ordenação',
            paginate: {
                first: 'Primeira',
                last: 'Última',
                next: 'Próxima',
                previous: 'Anterior',
            },
        },
    },
});

document.querySelectorAll('.toast').forEach((aviso) => Toast.getOrCreateInstance(aviso).show());
document.querySelectorAll('.modal[data-abrir]').forEach((modal) => Modal.getOrCreateInstance(modal).show());