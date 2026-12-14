/**
 * Módulo de Resaltado de Sintaxis SQL
 * Proporciona resaltado de sintaxis en tiempo real para el editor SQL
 */

const ReporteSQLHighlight = {
    // Inicializar el resaltado de sintaxis
    init() {
        console.log('🔧 Inicializando ReporteSQLHighlight...');
        this.setupSQLHighlight();
        console.log('✅ ReporteSQLHighlight inicializado');
    },

    // Configurar resaltado de sintaxis SQL
    setupSQLHighlight() {
        const textarea = document.getElementById('custom_sql');
        const highlightDiv = document.getElementById('sql-highlight');
        
        if (!textarea || !highlightDiv) {
            console.warn('⚠️ Elementos de resaltado SQL no encontrados');
            return;
        }

        // Función para resaltar el SQL
        const highlightSQL = () => {
            const sql = textarea.value;
            const highlighted = this.highlightSQLSyntax(sql);
            highlightDiv.innerHTML = highlighted;
        };

        // Eventos para actualizar el resaltado
        textarea.addEventListener('input', highlightSQL);
        textarea.addEventListener('scroll', () => {
            highlightDiv.scrollTop = textarea.scrollTop;
            highlightDiv.scrollLeft = textarea.scrollLeft;
        });

        // Sincronizar scroll
        textarea.addEventListener('scroll', () => {
            highlightDiv.scrollTop = textarea.scrollTop;
            highlightDiv.scrollLeft = textarea.scrollLeft;
        });

        // Sincronizar tamaño y posición
        const syncSize = () => {
            highlightDiv.style.width = textarea.offsetWidth + 'px';
            highlightDiv.style.height = textarea.offsetHeight + 'px';
        };

        // Sincronizar inicialmente y en resize
        syncSize();
        window.addEventListener('resize', syncSize);

        // Resaltado inicial
        highlightSQL();
    },

    // Función para resaltar sintaxis SQL
    highlightSQLSyntax(sql) {
        if (!sql) return '';

        // Escapar caracteres especiales para evitar conflictos con HTML
        const escapeHtml = (text) => {
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        };

        // Palabras clave SQL (ordenadas por longitud para evitar conflictos)
        const keywords = [
            'ORDER BY', 'GROUP BY', 'LEFT JOIN', 'RIGHT JOIN', 'INNER JOIN', 'OUTER JOIN',
            'IS NOT NULL', 'IS NULL', 'NOT IN', 'NOT LIKE',
            'SELECT', 'FROM', 'WHERE', 'AND', 'OR', 'NOT', 'IN', 'LIKE', 'BETWEEN',
            'JOIN', 'ON', 'AS', 'DISTINCT', 'COUNT', 'SUM', 'AVG', 'MAX', 'MIN',
            'CASE', 'WHEN', 'THEN', 'ELSE', 'END',
            'ASC', 'DESC', 'LIMIT', 'OFFSET', 'UNION', 'ALL'
        ];

        // Funciones SQL
        const functions = [
            'COUNT', 'SUM', 'AVG', 'MAX', 'MIN', 'CONCAT', 'SUBSTRING', 'LENGTH',
            'UPPER', 'LOWER', 'TRIM', 'DATE', 'NOW', 'CURDATE', 'CURTIME',
            'YEAR', 'MONTH', 'DAY', 'HOUR', 'MINUTE', 'SECOND'
        ];

        // Tipos de datos
        const dataTypes = [
            'INT', 'VARCHAR', 'TEXT', 'DATE', 'DATETIME', 'TIMESTAMP', 'DECIMAL',
            'FLOAT', 'DOUBLE', 'BOOLEAN', 'BLOB', 'JSON'
        ];

        // Operadores
        const operators = ['!=', '<>', '<=', '>=', '=', '<', '>', '+', '-', '*', '/', '%'];

        let highlighted = escapeHtml(sql);

        // Resaltar palabras clave (en orden de longitud descendente)
        keywords.forEach(keyword => {
            const regex = new RegExp(`\\b${keyword.replace(/\s+/g, '\\s+')}\\b`, 'gi');
            highlighted = highlighted.replace(regex, `<span class="sql-keyword">${keyword}</span>`);
        });

        // Resaltar funciones
        functions.forEach(func => {
            const regex = new RegExp(`\\b${func}\\s*\\(`, 'gi');
            highlighted = highlighted.replace(regex, `<span class="sql-function">${func}</span>(`);
        });

        // Resaltar tipos de datos
        dataTypes.forEach(type => {
            const regex = new RegExp(`\\b${type}\\b`, 'gi');
            highlighted = highlighted.replace(regex, `<span class="sql-datatype">${type}</span>`);
        });

        // Resaltar operadores (en orden de longitud descendente)
        operators.forEach(op => {
            const escapedOp = op.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(escapedOp, 'g');
            highlighted = highlighted.replace(regex, `<span class="sql-operator">${op}</span>`);
        });

        // Resaltar parámetros (palabras que empiezan con :)
        highlighted = highlighted.replace(/(:\w+)/g, '<span class="sql-parameter">$1</span>');

        // Resaltar strings (entre comillas simples o dobles)
        highlighted = highlighted.replace(/(['"])(.*?)\1/g, '<span class="sql-string">$1$2$1</span>');

        // Resaltar números
        highlighted = highlighted.replace(/\b\d+\.?\d*\b/g, '<span class="sql-number">$&</span>');

        // Resaltar comentarios (-- y /* */)
        highlighted = highlighted.replace(/--.*$/gm, '<span class="sql-comment">$&</span>');
        highlighted = highlighted.replace(/\/\*[\s\S]*?\*\//g, '<span class="sql-comment">$&</span>');

        return highlighted;
    }
};

// Hacer el módulo disponible globalmente
window.ReporteSQLHighlight = ReporteSQLHighlight; 