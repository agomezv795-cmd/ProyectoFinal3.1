/**
 * Calcula el tiempo restante hasta la fecha del evento y lo actualiza cada segundo.
 */

(function() {
    // Fecha del evento: sábado 20 de marzo de 2027 a las 9:00 a. m.
    const fechaEvento = new Date("2027-03-20T09:00:00").getTime();

    // Elementos del DOM
    const elementoDias = document.getElementById("dias");
    const elementoHoras = document.getElementById("horas");
    const elementoMinutos = document.getElementById("minutos");
    const elementoSegundos = document.getElementById("segundos");

    /**
     * Actualiza los valores del reloj de cuenta atrás
     */
    function actualizarCuentaRegresiva() {
        const ahora = new Date().getTime();
        const diferencia = fechaEvento - ahora;

        // Si el evento ya pasó, mostrar ceros
        if (diferencia < 0) {
            elementoDias.textContent = "00";
            elementoHoras.textContent = "00";
            elementoMinutos.textContent = "00";
            elementoSegundos.textContent = "00";
            return;
        }

        // Calcular días, horas, minutos y segundos
        const dias = Math.floor(diferencia / (1000 * 60 * 60 * 24)); //math, perimite realizar operaciones
        const horas = Math.floor((diferencia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutos = Math.floor((diferencia % (1000 * 60 * 60)) / (1000 * 60));
        const segundos = Math.floor((diferencia % (1000 * 60)) / 1000);

        // Mostrar valores con dos dígitos, cuando es menor a 10
        elementoDias.textContent = dias < 10 ? "0" + dias : dias; //textContent permite modificar el contenido de texto
        elementoHoras.textContent = horas < 10 ? "0" + horas : horas;
        elementoMinutos.textContent = minutos < 10 ? "0" + minutos : minutos;
        elementoSegundos.textContent = segundos < 10 ? "0" + segundos : segundos;
    }

    // Ejecutar inmediatamente y luego cada segundo
    actualizarCuentaRegresiva();
    setInterval(actualizarCuentaRegresiva, 1000); //metodo nativo para ejecutar repetidamente en un invervalo de tiempo "milisegundos"
})();