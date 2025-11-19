import './bootstrap';

class MusicPlayer {
    constructor() {
        this.audio = new Audio();
        this.currentSong = null;
        this.playlist = [];
        this.currentIndex = 0;
        this.isPlaying = false;
        this.volume = 1;

        this.initElements();
        this.initEventListeners();
        this.loadFromStorage();
    }

    initElements() {
        this.playBtn = document.getElementById('play-btn');
        this.prevBtn = document.getElementById('prev-btn');
        this.nextBtn = document.getElementById('next-btn');
        this.progressBar = document.getElementById('progress-bar');
        this.progressFill = document.getElementById('progress-fill');
        this.currentTimeEl = document.getElementById('current-time');
        this.durationEl = document.getElementById('duration');
        this.volumeSlider = document.getElementById('volume-slider');
        this.volumeFill = document.getElementById('volume-fill');
        this.nowPlayingTitle = document.getElementById('now-playing-title');
        this.nowPlayingArtist = document.getElementById('now-playing-artist');
        this.nowPlayingCover = document.getElementById('now-playing-cover');
    }

    initEventListeners() {
        if (this.playBtn) {
            this.playBtn.addEventListener('click', () => this.togglePlay());
        }

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => this.previous());
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => this.next());
        }

        if (this.progressBar) {
            this.progressBar.addEventListener('click', (e) => this.seek(e));
        }

        if (this.volumeSlider) {
            this.volumeSlider.addEventListener('click', (e) => this.changeVolume(e));
        }

        this.audio.addEventListener('timeupdate', () => this.updateProgress());
        this.audio.addEventListener('ended', () => this.next());
        this.audio.addEventListener('loadedmetadata', () => this.updateDuration());

        document.addEventListener('click', (e) => {
            const playBtn = e.target.closest('[data-play-song]');
            if (playBtn) {
                const songId = playBtn.dataset.playSong;
                const songTitle = playBtn.dataset.songTitle;
                const songArtist = playBtn.dataset.songArtist;
                const songUrl = playBtn.dataset.songUrl;
                const songCover = playBtn.dataset.songCover;

                this.loadSong({
                    id: songId,
                    title: songTitle,
                    artist: songArtist,
                    url: songUrl,
                    cover: songCover
                });
            }
        });
    }

    loadSong(song) {
        this.currentSong = song;
        this.audio.src = song.url;
        this.audio.load();
        this.audio.play();
        this.isPlaying = true;

        if (this.playlist.length === 0 || !this.playlist.find(s => s.id === song.id)) {
            this.buildPlaylistFromPage();
        }

        this.currentIndex = this.playlist.findIndex(s => s.id === song.id);
        if (this.currentIndex === -1) {
            this.playlist.push(song);
            this.currentIndex = this.playlist.length - 1;
        }

        this.updateUI();
        this.saveToStorage();
        this.updatePlayButton();

        this.saveListeningHistory(song.id);
    }

    saveListeningHistory(songId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) return;

        fetch('/history/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken.content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ song_id: songId })
        }).catch(error => {
            console.error('Error saving listening history:', error);
        });
    }

    buildPlaylistFromPage() {
        const songButtons = document.querySelectorAll('[data-play-song]');
        this.playlist = [];

        songButtons.forEach(btn => {
            const song = {
                id: btn.dataset.playSong,
                title: btn.dataset.songTitle,
                artist: btn.dataset.songArtist,
                url: btn.dataset.songUrl,
                cover: btn.dataset.songCover
            };
            this.playlist.push(song);
        });
    }

    togglePlay() {
        if (!this.currentSong) return;

        if (this.isPlaying) {
            this.audio.pause();
            this.isPlaying = false;
        } else {
            this.audio.play();
            this.isPlaying = true;
        }
        this.updatePlayButton();
    }

    next() {
        if (this.playlist.length === 0) {
            this.buildPlaylistFromPage();
        }

        if (this.playlist.length === 0) {
            if (this.currentSong) {
                this.audio.currentTime = 0;
                this.audio.play();
            }
            return;
        }

        this.currentIndex = (this.currentIndex + 1) % this.playlist.length;
        const nextSong = this.playlist[this.currentIndex];

        this.currentSong = nextSong;
        this.audio.src = nextSong.url;
        this.audio.load();
        this.audio.play();
        this.isPlaying = true;
        this.updateUI();
        this.updatePlayButton();

        this.saveListeningHistory(nextSong.id);
    }

    previous() {
        if (this.playlist.length === 0) {
            this.buildPlaylistFromPage();
        }

        if (this.playlist.length === 0) {
            if (this.currentSong) {
                this.audio.currentTime = 0;
                this.audio.play();
            }
            return;
        }

        this.currentIndex = (this.currentIndex - 1 + this.playlist.length) % this.playlist.length;
        const prevSong = this.playlist[this.currentIndex];

        this.currentSong = prevSong;
        this.audio.src = prevSong.url;
        this.audio.load();
        this.audio.play();
        this.isPlaying = true;
        this.updateUI();
        this.updatePlayButton();

        this.saveListeningHistory(prevSong.id);
    }

    seek(e) {
        const percent = e.offsetX / this.progressBar.offsetWidth;
        this.audio.currentTime = percent * this.audio.duration;
    }

    changeVolume(e) {
        const percent = e.offsetX / this.volumeSlider.offsetWidth;
        this.volume = percent;
        this.audio.volume = percent;
        if (this.volumeFill) {
            this.volumeFill.style.width = `${percent * 100}%`;
        }
    }

    updateProgress() {
        if (!this.audio.duration) return;
        const percent = (this.audio.currentTime / this.audio.duration) * 100;
        if (this.progressFill) {
            this.progressFill.style.width = `${percent}%`;
        }
        if (this.currentTimeEl) {
            this.currentTimeEl.textContent = this.formatTime(this.audio.currentTime);
        }
    }

    updateDuration() {
        if (this.durationEl) {
            this.durationEl.textContent = this.formatTime(this.audio.duration);
        }
    }

    updateUI() {
        if (this.nowPlayingTitle && this.currentSong) {
            this.nowPlayingTitle.textContent = this.currentSong.title;
        }
        if (this.nowPlayingArtist && this.currentSong) {
            this.nowPlayingArtist.textContent = this.currentSong.artist;
        }
        if (this.nowPlayingCover && this.currentSong && this.currentSong.cover) {
            this.nowPlayingCover.style.backgroundImage = `url(${this.currentSong.cover})`;
            this.nowPlayingCover.style.backgroundSize = 'cover';
        }
    }

    updatePlayButton() {
        if (this.playBtn) {
            this.playBtn.innerHTML = this.isPlaying ? '⏸' : '▶️';
        }
    }

    formatTime(seconds) {
        if (isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    saveToStorage() {
        if (this.currentSong) {
            localStorage.setItem('currentSong', JSON.stringify(this.currentSong));
            localStorage.setItem('currentTime', this.audio.currentTime);
        }
    }

    loadFromStorage() {
        const savedSong = localStorage.getItem('currentSong');
        const savedTime = localStorage.getItem('currentTime');

        if (savedSong) {
            this.currentSong = JSON.parse(savedSong);
            this.updateUI();
        }
    }
}

window.toggleLike = function(itemType, itemId, button) {
    fetch('/like/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            item_type: itemType,
            item_id: itemId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.liked) {
            button.innerHTML = '❤️';
            button.style.color = '#1ed760';
        } else {
            button.innerHTML = '🤍';
            button.style.color = 'var(--text-subdued)';
        }

        if (window.showNotification) {
            window.showNotification(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
};

window.addToPlaylist = function(songId) {
    fetch('/user/playlists-list', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(playlists => {
        if (playlists.length === 0) {
            if (confirm('Bạn chưa có playlist nào. Tạo playlist mới?')) {
                window.location.href = '/playlists/create';
            }
            return;
        }

        let html = '<div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 10000; display: flex; align-items: center; justify-content: center;" onclick="this.remove()">';
        html += '<div style="background: var(--bg-elevated); border-radius: 8px; padding: 24px; max-width: 400px; width: 90%;" onclick="event.stopPropagation()">';
        html += '<h3 style="margin-bottom: 16px;">Thêm vào playlist</h3>';

        playlists.forEach(playlist => {
            html += `<div style="padding: 12px; margin-bottom: 8px; background: var(--bg-highlight); border-radius: 4px; cursor: pointer; transition: all 0.2s;"
                          onmouseover="this.style.background='#282828'"
                          onmouseout="this.style.background='var(--bg-highlight)'"
                          onclick="addSongToPlaylist(${playlist.id}, ${songId}, this)">
                        <strong>${playlist.title}</strong>
                        <div style="font-size: 12px; color: var(--text-subdued);">${playlist.songs_count} bài hát</div>
                    </div>`;
        });

        html += '</div></div>';

        document.body.insertAdjacentHTML('beforeend', html);
    });
};

window.addSongToPlaylist = function(playlistId, songId, element) {
    fetch(`/playlists/${playlistId}/add-song`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ song_id: songId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            element.style.background = 'var(--essential-positive)';
            element.innerHTML = '<strong>✓ Đã thêm!</strong>';
            setTimeout(() => {
                element.closest('[style*="position: fixed"]').remove();
            }, 1000);
        }
    });
};

window.showNotification = function(message) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = 'position: fixed; bottom: 100px; left: 50%; transform: translateX(-50%); background: #282828; color: white; padding: 12px 24px; border-radius: 4px; z-index: 10000; font-size: 14px; font-weight: 600;';
    document.body.appendChild(notification);

    setTimeout(() => notification.remove(), 3000);
};

function loadLikedStates() {
    const likeButtons = document.querySelectorAll('.like-btn[data-song-id]');

    if (likeButtons.length === 0) return;

    likeButtons.forEach(button => {
        const songId = button.dataset.songId;
        const itemType = button.dataset.itemType || 'song';

        fetch(`/like/check?item_type=${itemType}&item_id=${songId}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.liked) {
                button.innerHTML = '❤️';
                button.style.color = '#1ed760';
            } else {
                button.innerHTML = '🤍';
                button.style.color = 'var(--text-subdued)';
            }
        })
        .catch(error => {
            console.error('Error checking like status:', error);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    window.player = new MusicPlayer();

    loadLikedStates();

    const ajaxLinks = document.querySelectorAll('[data-ajax-link]');
    ajaxLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const url = link.href;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.querySelector('.content-wrapper');
                const currentContent = document.querySelector('.content-wrapper');

                if (newContent && currentContent) {
                    currentContent.innerHTML = newContent.innerHTML;
                    window.history.pushState({}, '', url);

                    loadLikedStates();
                }
            });
        });
    });
});
