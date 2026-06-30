const API_KEY = "api_live_tGqOcx8MRscBb8deS5MWeoHuUYW1HtvEZ4gJ4PJJEpZHS7rgHDTXY";
const container = document.getElementById("news-container");
async function loadNews() {
    try {
        const response = await fetch("get_news.php");
        if (!response.ok) {
            throw new Error(`Ошибка: ${response.status}`);
        }
        const data = await response.json();
        console.log(data);
        container.innerHTML = "";
        data.results.forEach((news, index) => {
            const images = [
                "img/news1.png",
                "img/news2.png",
                "img/news3.png",
                "img/news4.png"
            ];
            const card = document.createElement("div");
            card.classList.add("news-card");
            card.innerHTML = `
                <div class="news-image">

                    <img src="${images[index]}"
                        alt="${news.title}">
                </div>
                <div class="news-description">
                    <p class="date">
                        ${new Date(news.published_at)
                            .toLocaleDateString("ru-RU")}
                    </p>
                    <h3>${news.title}</h3>
                    <p>
                        ${
                            news.description
                            ? news.description.substring(0,150) + "..."
                            : "Описание отсутствует"
                        }
                    </p>
                    <button class="btn-light">
                        <a href="${news.href}" target="_blank">
                            Читать далее
                        </a>
                    </button>
                </div>
            `;
            container.appendChild(card);
        });
    }
    catch(error) {
        console.error(error);
        container.innerHTML =
            "<p style='color:white'>Не удалось загрузить новости.</p>";
    }
}
loadNews();