// admin.js - Funciones del panel de administración

document.addEventListener('DOMContentLoaded', function() {
    // Tablas de datos con DataTables
    const dataTables = document.querySelectorAll('.data-table');
    
    if (dataTables.length > 0) {
        // Cargar DataTables desde CDN dinámicamente si no está cargado
        if (!$.fn.DataTable) {
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css';
            document.head.appendChild(css);
            
            const script = document.createElement('script');
            script.src = 'https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js';
            script.onload = initDataTables;
            document.body.appendChild(script);
        } else {
            initDataTables();
        }
    }
    
    function initDataTables() {
        dataTables.forEach(table => {
            $(table).DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                responsive: true,
                order: [[0, 'desc']]
            });
        });
    }
    
    // Editor de texto enriquecido
    const textEditors = document.querySelectorAll('.rich-text-editor');
    
    if (textEditors.length > 0) {
        // Cargar CKEditor dinámicamente
        if (!CKEDITOR) {
            const script = document.createElement('script');
            script.src = 'https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js';
            script.onload = initEditors;
            document.body.appendChild(script);
        } else {
            initEditors();
        }
    }
    
    function initEditors() {
        textEditors.forEach(editor => {
            CKEDITOR.replace(editor, {
                toolbar: [
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
                    { name: 'links', items: ['Link', 'Unlink'] },
                    { name: 'styles', items: ['Format', 'FontSize'] },
                    { name: 'colors', items: ['TextColor', 'BGColor'] },
                    { name: 'insert', items: ['Image', 'Table'] },
                    { name: 'document', items: ['Source'] }
                ]
            });
        });
    }
    
    // Selector de imágenes
    const imageUploadButtons = document.querySelectorAll('.image-upload-button');
    
    imageUploadButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            
            input.onchange = e => {
                const file = e.target.files[0];
                if (!file) return;
                
                // Aquí normalmente subiríamos el archivo al servidor
                // Pero para el ejemplo usaremos una URL local
                const reader = new FileReader();
                
                reader.onload = event => {
                    const previewId = this.dataset.preview;
                    const preview = document.getElementById(previewId);
                    
                    if (preview) {
                        preview.src = event.target.result;
                        preview.style.display = 'block';
                    }
                    
                    // Actualizar campo oculto con la ruta de la imagen
                    const hiddenInput = document.getElementById(this.dataset.input);
                    if (hiddenInput) {
                        // En un caso real, aquí pondríamos la URL del servidor
                        hiddenInput.value = event.target.result;
                    }
                };
                
                reader.readAsDataURL(file);
            };
            
            input.click();
        });
    });
    
    // Confirmación para acciones importantes
    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('¿Estás seguro de que deseas eliminar este elemento? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });
    
    // Selector de fecha
    $('.datepicker').datepicker({
        dateFormat: 'yy-mm-dd',
        changeMonth: true,
        changeYear: true
    });
    
    // Estadísticas en tiempo real
    if (document.getElementById('stats-container')) {
        fetch('/admin/api/estadisticas.php')
            .then(response => response.json())
            .then(data => {
                renderStats(data);
            });
            
        // Actualizar cada 5 minutos
        setInterval(() => {
            fetch('/admin/api/estadisticas.php')
                .then(response => response.json())
                .then(data => {
                    renderStats(data);
                });
        }, 300000);
    }
    
    function renderStats(data) {
        document.getElementById('total-ventas').textContent = data.total_ventas;
        document.getElementById('ordenes-pendientes').textContent = data.ordenes_pendientes;
        document.getElementById('clientes-nuevos').textContent = data.clientes_nuevos;
        document.getElementById('productos-stock').textContent = data.productos_stock;
        
        // Renderizar gráfico de ventas
        if (window.Chart && document.getElementById('sales-chart')) {
            const ctx = document.getElementById('sales-chart').getContext('2d');
            
            // Destruir gráfico anterior si existe
            if (window.salesChart) {
                window.salesChart.destroy();
            }
            
            window.salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.ventas_ultimos_7_dias.labels,
                    datasets: [{
                        label: 'Ventas últimos 7 días',
                        data: data.ventas_ultimos_7_dias.data,
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.05)',
                        pointRadius: 3,
                        pointBackgroundColor: '#4e73df',
                        tension: 0.3
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }
    
    // Gestión de stock
    const stockForms = document.querySelectorAll('.stock-form');
    
    stockForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const productId = formData.get('product_id');
            const quantity = formData.get('quantity');
            
            fetch('/admin/acciones/actualizar-stock.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Actualizar UI
                    const stockElement = document.querySelector(`.stock-value[data-id="${productId}"]`);
                    if (stockElement) {
                        stockElement.textContent = quantity;
                    }
                    
                    // Mostrar notificación
                    showNotification('Stock actualizado correctamente', 'success');
                } else {
                    showNotification('Error al actualizar stock: ' + data.error, 'error');
                }
            });
        });
    });
    
    // Función para mostrar notificaciones en admin
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `admin-notification ${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                ${message}
            </div>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 5000);
    }
});