document.addEventListener('DOMContentLoaded', function() {
    // ===== МОБИЛЬНОЕ МЕНЮ =====
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // ===== AJAX: ДОБАВЛЕНИЕ В КОРЗИНУ =====
    const addButtons = document.querySelectorAll('.add-to-cart');
    addButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const originalText = this.textContent;
            
            // Меняем текст кнопки
            this.textContent = '⏳ Добавление...';
            this.disabled = true;
            
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=add&product_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Обновляем счётчик
                    const cartBadge = document.getElementById('cart-count');
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                    }
                    
                    showNotification('✅ ' + data.message);
                    
                    this.textContent = '✅ Добавлено';
                    setTimeout(() => {
                        this.textContent = originalText;
                        this.disabled = false;
                    }, 2000);
                }
            })
            .catch(error => {
                showNotification('❌ Ошибка при добавлении');
                this.textContent = originalText;
                this.disabled = false;
            });
        });
    });
    
    // ===== AJAX: УДАЛЕНИЕ ИЗ КОРЗИНЫ =====
    const removeButtons = document.querySelectorAll('.remove-from-cart');
    removeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const cartItem = this.closest('.cart-item');
            
            if (!confirm('Удалить товар из корзины?')) return;
            
            this.textContent = '⏳ Удаление...';
            this.disabled = true;
            
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=remove&product_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Обновляем счётчик
                    const cartBadge = document.getElementById('cart-count');
                    if (cartBadge) {
                        cartBadge.textContent = data.count;
                    }
                    
                    // Анимируем удаление
                    if (cartItem) {
                        cartItem.style.transition = 'all 0.3s';
                        cartItem.style.opacity = '0';
                        cartItem.style.transform = 'translateX(100px)';
                        setTimeout(() => {
                            cartItem.remove();
                            updateCartTotal();
                            
                            // Проверяем, пуста ли корзина
                            const remainingItems = document.querySelectorAll('.cart-item');
                            if (remainingItems.length === 0) {
                                const cartSection = document.querySelector('.cart');
                                if (cartSection) {
                                    cartSection.innerHTML = `
                                        <h1>🛒 Корзина</h1>
                                        <div class="empty-cart">
                                            <p>😿 Корзина пуста</p>
                                            <a href="catalog.php" class="btn-primary">Перейти в каталог</a>
                                        </div>
                                    `;
                                }
                            }
                        }, 300);
                    }
                    
                    showNotification('🗑️ ' + data.message);
                }
            })
            .catch(error => {
                showNotification('❌ Ошибка при удалении');
                this.textContent = '✕ Удалить';
                this.disabled = false;
            });
        });
    });
    
    // ===== AJAX: ОЧИСТКА КОРЗИНЫ =====
    const clearButton = document.getElementById('clear-cart');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            if (!confirm('Очистить корзину полностью?')) return;
            
            this.textContent = '⏳ Очистка...';
            this.disabled = true;
            
            fetch('cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=clear'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const cartBadge = document.getElementById('cart-count');
                    if (cartBadge) {
                        cartBadge.textContent = 0;
                    }
                    
                    showNotification('🗑️ ' + data.message);
                    
                    // Перезагружаем страницу для обновления корзины
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            })
            .catch(error => {
                showNotification('❌ Ошибка при очистке');
                this.textContent = '🗑️ Очистить корзину';
                this.disabled = false;
            });
        });
    }
    
    // ===== ОБНОВЛЕНИЕ ИТОГА КОРЗИНЫ =====
    function updateCartTotal() {
        const cartItems = document.querySelectorAll('.cart-item');
        let total = 0;
        cartItems.forEach(item => {
            const priceElement = item.querySelector('.price');
            if (priceElement) {
                const price = parseInt(priceElement.textContent.replace(/\s/g, '').replace('₽', ''));
                if (!isNaN(price)) total += price;
            }
        });
        
        const totalElement = document.getElementById('cart-total-price');
        if (totalElement) {
            totalElement.textContent = total.toLocaleString();
        }
        
        const countElement = document.getElementById('cart-total-count');
        if (countElement) {
            countElement.textContent = cartItems.length;
        }
    }
    
    // ===== УВЕДОМЛЕНИЯ =====
    function showNotification(message) {
        // Удаляем старые уведомления
        const oldNotifications = document.querySelectorAll('.notification');
        oldNotifications.forEach(n => n.remove());
        
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.textContent = message;
        document.body.appendChild(notification);
        
        // Показываем с задержкой для анимации
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);
        
        // Скрываем через 3 секунды
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // ===== АНИМАЦИЯ КАРТОЧЕК =====
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
});