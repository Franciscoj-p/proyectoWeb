document.addEventListener("DOMContentLoaded", function() {
    var menuBtn = document.querySelector('.menu_btn');
    var contMenu = document.querySelector('.cont_menu');
    var menu = document.querySelector('.menu');

    menuBtn.addEventListener('click', function(e) { // al dar click al menu
        e.preventDefault();
        if (contMenu.classList.contains('show')) {
            contMenu.classList.remove('show'); // Si la clase "show" está presente, la elimina
            setTimeout(function() {
                menu.style.display = 'none'; // Cambia el display del menú a "none" después de un retraso
            }, 300); 
        } else { // si no esta la clase "show"
            menu.style.display = 'flex'; // Cambia el display del menú a "flex"
            setTimeout(function() {
                contMenu.classList.add('show'); // Añade la clase "show" después de un retraso
            }, 100);
        }
    });
});