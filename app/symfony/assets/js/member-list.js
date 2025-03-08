window.addEventListener('load', function () {
    if (typeof jQuery === 'undefined' || typeof jQuery.fn.DataTable === 'undefined') {
        console.error('jQuery ou DataTables non chargé');
        return;
    }

    if (typeof window.memberListConfig === 'undefined') {
        console.error('Configuration de la liste des membres non trouvée');
        return;
    }

    const config = window.memberListConfig;

    $('#memberTable').DataTable({
        paging: false,
        ordering: true,
        info: false,
        searching: true,
        language: {
            search: "",
            searchPlaceholder: config.translations.search,
            zeroRecords: config.translations.zeroRecords,
            infoEmpty: config.translations.infoEmpty,
            infoFiltered: config.translations.infoFiltered
        }
    });

    $('.dataTables_filter input').addClass('form-control');

    function showFlashMessage(type, message) {
        const iconClass = type === 'success' ? 'fas fa-check' : 
                         type === 'warning' ? 'fas fa-exclamation-triangle' : 
                         'fas fa-ban';

        const $message = $(`
            <div class="flash-message ${type}" role="alert">
                <div style="color: #fff;">
                    <i class="${iconClass}"></i>
                    ${message}
                </div>
                <button type="button" class="flash-close">&times;</button>
            </div>
        `);

        $('.flash-messages').append($message);

        setTimeout(() => {
            $message.addClass('hiding');
            setTimeout(() => $message.remove(), 500);
        }, 5000);

        $message.find('.flash-close').on('click', function () {
            $message.addClass('hiding');
            setTimeout(() => $message.remove(), 500);
        });
    }

    $('.list__toggle-input').on('change', function () {
        const $this = $(this);
        const memberId = $this.data('memberId');
        const isChecked = $this.prop('checked');
        const $statusText = $this.closest('td').find('.status-text');

        const $loadingMessage = $(`
            <div class="flash-message warning" role="alert">
                <div>
                    <i class="fas fa-spinner fa-spin"></i>
                    ${config.translations.statusLoading}
                </div>
            </div>
        `);
        $('.flash-messages').append($loadingMessage);

        $.ajax({
            url: config.toggleStatusUrl.replace('MEMBER_ID', memberId),
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).done(function (data) {
            $loadingMessage.remove();
            if (data.success) {
                showFlashMessage('success', data.message);
                $statusText
                    .text(isChecked ? config.translations.statusActive : config.translations.statusInactive)
                    .removeClass('text-success text-danger')
                    .addClass(isChecked ? 'text-success' : 'text-danger');
            } else {
                $this.prop('checked', !isChecked);
                showFlashMessage('error', data.message || config.translations.statusUpdateError);
            }
        }).fail(function () {
            $loadingMessage.remove();
            $this.prop('checked', !isChecked);
            showFlashMessage('error', config.translations.statusUpdateError);
        });
    });
});