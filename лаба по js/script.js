// Массив фактов
const facts = ["Я люблю программирование", "Мой любимый язык - TypeScript", "Я люблю кошек!"];

// Случайный факт
function getRandomFact() {
    const randomIndex = Math.floor(Math.random() * facts.length);
    return facts[randomIndex];
}

// Запрашиваем имя пользователя
let name = prompt("Как вас зовут?");

// Выодим приветствие
alert("Привет, " + name + "!");

// Отслеживаем событие нажатия на кнопку
document.getElementById("myBtn").addEventListener("click", () => {
    alert("Кнопка нажата");
});

document.getElementById("factBtn").addEventListener("click", () => {
    alert(getRandomFact());
});

// Инициализация счётчика
let clickCount = 0;

// Получение кнопки
const button = document.getElementById("counterBtn");

// Добавление обработчика событий
button.addEventListener("click", () => {
    clickCount++; // Увеличение счётчика
    console.log("Количество нажатий: " + clickCount);
});
