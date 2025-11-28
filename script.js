const prevButton = document.getElementById('prev');
const nextButton = document.getElementById('next');
const items = document.querySelectorAll('.item');
const dots = document.querySelectorAll('.dot');
const numberIndicator = document.querySelector('.numbers');

let active = 0;
const total = items.length;
let timer;


function update(direction) {

    
    document.querySelector('.item.active').classList.remove('active');
    document.querySelector('.dot.active').classList.remove('active');

    
    active += direction;

    if (active < 0) active = total - 1;
    if (active >= total) active = 0;

    
    items[active].classList.add('active');
    dots[active].classList.add('active');

    
    numberIndicator.textContent = String(active + 1).padStart(2, '0');

    resetTimer(); 
}


prevButton.addEventListener('click', () => update(-1));
nextButton.addEventListener('click', () => update(1));

function startAutoPlay() {
    timer = setInterval(() => {
        update(1);
    }, 6000); 
}

function resetTimer() {
    clearInterval(timer);
    startAutoPlay();
}

startAutoPlay();