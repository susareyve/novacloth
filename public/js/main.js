// main.js - Funcionalidades generales del sitio

document.addEventListener('DOMContentLoaded', function() {
    // Menú responsive
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
    
    // Botón "Volver arriba"
    const backToTopButton = document.getElementById('backToTop');
    
    if (backToTopButton) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });
        
        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Cerrar mensajes flash
    const flashCloseButtons = document.querySelectorAll('.flash-close');
    
    flashCloseButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.flash').style.opacity = '0';
            setTimeout(() => {
                this.closest('.flash').remove();
            }, 300);
        });
    });
    
    // Búsqueda en tiempo real
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', debounce(function() {
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchResults.style.display = 'none';
                return;
            }
            
            fetch(`/api/buscar.php?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        searchResults.innerHTML = data.map(product => `
                            <a href="/producto.php?id=${product.id}" class="search-item">
                                <img src="${product.imagen}" alt="${product.nombre}">
                                <div>
                                    <div class="search-item-title">${product.nombre}</div>
                                    <div class="search-item-price">${product.precio}</div>
                                </div>
                            </a>
                        `).join('');
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.innerHTML = '<div class="search-no-results">No se encontraron productos</div>';
                        searchResults.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error en la búsqueda:', error);
                });
        }, 300));
        
        // Ocultar resultados al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    }
    
    // Galería de imágenes de productos
    const productGalleries = document.querySelectorAll('.product-gallery');
    
    productGalleries.forEach(gallery => {
        const mainImage = gallery.querySelector('.gallery-main img');
        const thumbnails = gallery.querySelectorAll('.gallery-thumbnails img');
        
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                // Actualizar imagen principal
                mainImage.src = this.src;
                mainImage.alt = this.alt;
                
                // Actualizar estado activo
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
    
    // Selector de tallas
    const sizeSelectors = document.querySelectorAll('.size-selector');
    
    sizeSelectors.forEach(selector => {
        const options = selector.querySelectorAll('.size-option');
        
        options.forEach(option => {
            option.addEventListener('click', function() {
                // Actualizar estado activo
                options.forEach(o => o.classList.remove('active'));
                this.classList.add('active');
                
                // Actualizar input oculto
                selector.querySelector('input[type="hidden"]').value = this.dataset.size;
            });
        });
    });
    
    // Funciones de favoritos
    const favoriteButtons = document.querySelectorAll('.favorite-btn');
    
    favoriteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            const isFavorite = this.classList.contains('active');
            
            fetch('/acciones/favoritos.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    productId: productId,
                    action: isFavorite ? 'remove' : 'add'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.classList.toggle('active');
                    this.querySelector('i').classList.toggle('fas');
                    this.querySelector('i').classList.toggle('far');
                    
                    // Actualizar contador de favoritos
                    const favoritesCount = document.getElementById('favorites-count');
                    if (favoritesCount) {
                        const currentCount = parseInt(favoritesCount.textContent);
                        favoritesCount.textContent = isFavorite ? currentCount - 1 : currentCount + 1;
                    }
                } else {
                    console.error('Error al actualizar favoritos:', data.error);
                }
            });
        });
    });
});

// Función para debounce
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}

// Función para formatear números como precio
function formatPrice(price) {
    return new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: 2
    }).format(price);
}