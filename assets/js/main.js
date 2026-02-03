const input = document.getElementById("search-input");
const list = document.getElementById("autocomplete-list");

let currentIndex = -1;

if (input) {

    input.addEventListener("input", function () {
        const query = this.value.trim();
        currentIndex = -1;
        list.innerHTML = "";

        if (query.length < 2) return;

        fetch(`ajax_search.php?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                list.innerHTML = "";

                data.forEach(item => {
                    const li = document.createElement("li");
                    li.textContent = item.title;

                    li.addEventListener("click", () => {
                        window.location.href =
                            `search.php?q=${encodeURIComponent(item.title)}`;
                    });

                    list.appendChild(li);
                });
            });
    });

    input.addEventListener("keydown", function (e) {
        const items = list.querySelectorAll("li");
        if (!items.length) return;

        if (e.key === "ArrowDown") {
            e.preventDefault();
            currentIndex++;
            if (currentIndex >= items.length) currentIndex = 0;
            updateActive(items);
        }

        else if (e.key === "ArrowUp") {
            e.preventDefault();
            currentIndex--;
            if (currentIndex < 0) currentIndex = items.length - 1;
            updateActive(items);
        }

        else if (e.key === "Enter") {
            if (currentIndex >= 0) {
                e.preventDefault();
                items[currentIndex].click();
            }
        }
    });
}

function updateActive(items) {
    items.forEach(item => item.classList.remove("active"));
    if (currentIndex >= 0) {
        items[currentIndex].classList.add("active");
    }
}
