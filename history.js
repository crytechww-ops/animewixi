/**
 * AnimeWixi Watch History & Continue Watching Logic
 * Uses LocalStorage for performance and instant access.
 */

const AW_HISTORY_KEY = 'animewixi_watch_history';
const MAX_HISTORY_ITEMS = 10;

const WatchHistory = {
    // 1. حفظ الحلقة في التاريخ
    saveStep: function(episodeData) {
        let history = this.getHistory();
        
        // إزالة الحلقة إذا كانت موجودة مسبقاً (لتحديث ترتيبها للأحدث)
        history = history.filter(item => item.id !== episodeData.id);
        
        // إضافة الحلقة في بداية المصفوفة
        history.unshift(episodeData);
        
        // الحفاظ على عدد معين من العناصر فقط
        if (history.length > MAX_HISTORY_ITEMS) {
            history.pop();
        }
        
        localStorage.setItem(AW_HISTORY_KEY, JSON.stringify(history));
    },

    // 2. جلب قائمة التاريخ
    getHistory: function() {
        const data = localStorage.getItem(AW_HISTORY_KEY);
        return data ? JSON.parse(data) : [];
    },

    // 3. عرض قسم "أكمل المشاهدة" في الواجهة
    renderContinueWatching: function(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const history = this.getHistory();
        if (history.length === 0) {
            container.style.display = 'none';
            return;
        }

        let html = `
            <section class="continue-watching-section">
                <div class="section-header">
                    <h2 class="section-title">أكمل المشاهدة</h2>
                </div>
                <div class="continue-grid">
        `;

        history.forEach(item => {
            const progress = (item.time / item.duration) * 100 || 0;
            html += `
                <div class="continue-card">
                    <a href="${item.url}" class="continue-link">
                        <div class="continue-thumb">
                            <img src="${item.thumb}" alt="${item.title}">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: ${progress}%"></div>
                            </div>
                            <div class="play-icon-mini">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </div>
                        </div>
                        <div class="continue-info">
                            <h4 class="anime-name">${item.animeTitle}</h4>
                            <span class="ep-name">الحلقة ${item.epNumber}</span>
                        </div>
                    </a>
                </div>
            `;
        });

        html += `</div></section>`;
        container.innerHTML = html;
        container.style.display = 'block';
    }
};