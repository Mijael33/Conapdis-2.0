var audit_logs = function () {

    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'ID' },
        {
            data: 'description', name: 'description', title: 'Acción',
            render: function (data) {
                if (data === 'impersonation_started') return '<span class="badge bg-info">Impersonación iniciada</span>';
                if (data === 'impersonation_stopped') return '<span class="badge bg-secondary">Impersonación terminada</span>';
                return data || '';
            }
        },
        {
            data: 'properties', name: 'properties', title: 'Actor',
            render: function (data, type, row) {
                try {
                    const p = typeof data === 'string' ? JSON.parse(data) : (data || {});
                    if (p.original_user) {
                        const u = p.original_user;
                        return `${u.name || ''} <small class="text-muted">(${u.email || ''})</small>`;
                    }
                    if (p.original_user_id) return `ID ${p.original_user_id}`;
                } catch(e) {}
                return row.user_id ? `ID ${row.user_id}` : '';
            }
        },
        {
            data: 'properties', name: 'properties', title: 'Objetivo',
            render: function (data, type, row) {
                try {
                    const p = typeof data === 'string' ? JSON.parse(data) : (data || {});
                    if (p.target_user) {
                        const u = p.target_user;
                        return `${u.name || ''} <small class="text-muted">(${u.email || ''})</small>`;
                    }
                    if (p.target_user_id) return `ID ${p.target_user_id}`;
                } catch(e) {}
                return row.subject_id ? `ID ${row.subject_id}` : '';
            }
        },
        { data: 'host', name: 'host', title: 'IP' },
        { data: 'created_at', name: 'created_at', title: 'Fecha' },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                return Crud(data);
            }
        }
    ];

    return {

        init: function () {
            var table = datatables({
                columns,
                url,
                excel: true
            })
        }
    };

}();

jQuery(document).ready(function () {
    audit_logs.init();
});