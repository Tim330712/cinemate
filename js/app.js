// =============================
// CineMate App
// =============================

// Переход на страницу фильма с сохранением названия
document.querySelectorAll('.movie-card, .catalog-card, .movie-item, .card').forEach(card => {
    card.addEventListener('click', function(e) {
        const title = this.querySelector('h3')?.textContent || 
                      this.querySelector('.movie-title')?.textContent || 
                      this.dataset.title || 
                      'Фильм';
        
        localStorage.setItem('selectedMovie', title);
        window.location.href = 'movie.html';
    });
});

// =============================
// Поиск по каталогу
// =============================

function setupCatalogSearch() {
    const searchInput = document.getElementById('catalogSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const value = this.value.toLowerCase();
            const cards = document.querySelectorAll('.movie-card');
            
            cards.forEach(card => {
                const title = card.dataset.title?.toLowerCase() || 
                             card.querySelector('h3')?.textContent?.toLowerCase() || 
                             '';
                
                if (title.includes(value)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
}

// =============================
// Поиск на главной
// =============================

function setupGlobalSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.toLowerCase();
                if (query.length > 0) {
                    localStorage.setItem('searchQuery', query);
                    window.location.href = 'catalog.html';
                }
            }
        });
    }
}

// =============================
// Загрузка названия фильма на страницу карточки
// =============================

function loadMovieTitle() {
    const titleElement = document.querySelector('.movie-info h1');
    if (titleElement) {
        const selectedMovie = localStorage.getItem('selectedMovie');
        if (selectedMovie) {
            titleElement.textContent = selectedMovie;
        }
    }
}

// =============================
// Буду смотреть (добавление в список)
// =============================

function setupWatchButton() {
    const watchButton = document.querySelector('.btn-watch, .poster-btn:first-child');
    if (watchButton) {
        watchButton.addEventListener('click', function() {
            const movie = document.querySelector('.movie-info h1')?.textContent || 'Фильм';
            let watchlist = JSON.parse(localStorage.getItem('watchlist') || '[]');
            if (!watchlist.includes(movie)) {
                watchlist.push(movie);
                localStorage.setItem('watchlist', JSON.stringify(watchlist));
            }
            alert('Добавлено в список просмотра!');
        });
    }
}

// =============================
// Просмотрено (отметка просмотра)
// =============================

function setupWatchedButton() {
    const watchedButton = document.querySelector('.btn-watched, .poster-btn:nth-child(2)');
    if (watchedButton) {
        watchedButton.addEventListener('click', function() {
            const movie = document.querySelector('.movie-info h1')?.textContent || 'Фильм';
            let watched = JSON.parse(localStorage.getItem('watched') || '[]');
            if (!watched.includes(movie)) {
                watched.push(movie);
                localStorage.setItem('watched', JSON.stringify(watched));
            }
            alert('Фильм отмечен как просмотренный!');
        });
    }
}

// =============================
// Загрузка списка просмотра в профиль
// =============================

function loadWatchlist() {
    const container = document.getElementById('watchlistContainer');
    if (container) {
        const watchlist = JSON.parse(localStorage.getItem('watchlist') || '[]');
        if (watchlist.length > 0) {
            container.innerHTML = watchlist.map(movie => `
                <div class="card">
                    <h3>${escapeHtml(movie)}</h3>
                    <p style="color: #ffc107;">Буду смотреть</p>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p style="color: #888;">Список просмотра пуст</p>';
        }
    }
}

// =============================
// Загрузка просмотренных фильмов
// =============================

function loadWatched() {
    const container = document.getElementById('watchedContainer');
    if (container) {
        const watched = JSON.parse(localStorage.getItem('watched') || '[]');
        if (watched.length > 0) {
            container.innerHTML = watched.map(movie => `
                <div class="card">
                    <h3>${escapeHtml(movie)}</h3>
                    <p style="color: #22c55e;">✅ Просмотрено</p>
                </div>
            `).join('');
        } else {
            container.innerHTML = '<p style="color: #888;">Нет просмотренных фильмов</p>';
        }
    }
}

// =============================
// Выход из аккаунта
// =============================

function logout() {
    localStorage.removeItem('cineMateCurrentUser');
    localStorage.removeItem('selectedMovie');
    window.location.href = 'login.html';
}

// =============================
// Вспомогательные функции
// =============================

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// =============================
// Инициализация
// =============================

document.addEventListener('DOMContentLoaded', function() {
    setupCatalogSearch();
    setupGlobalSearch();
    loadMovieTitle();
    setupWatchButton();
    setupWatchedButton();
    loadWatchlist();
    loadWatched();
});
