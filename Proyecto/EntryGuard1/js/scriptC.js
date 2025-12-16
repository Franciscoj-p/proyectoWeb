document.addEventListener("DOMContentLoaded", () => {
    let codigoBarrasLeido;

    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(function (stream) {
            Quagga.init({
                inputStream: {
                    constraints: {
                        width: 1280, 
                        height: 720, 
                        facingMode: 'environment'
                    },
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#camera-container'),
                },
                decoder: {
                    readers: ["code_39_reader"]
                }
            }, function (err) {
                if (err) {
                    console.log(err);
                    return;
                }
                console.log("Iniciado correctamente");
                Quagga.start();
            });

            Quagga.onDetected((data) => {
                codigoBarrasLeido = data.codeResult.code;
                Quagga.stop();
                console.log("Éxito: " + codigoBarrasLeido);
                var input = document.getElementById("id_persona");
                input.value = codigoBarrasLeido;
                document.getElementById("formulario").submit();

            });

            Quagga.onProcessed(function (result) {
                var drawingCtx = Quagga.canvas.ctx.overlay,
                    drawingCanvas = Quagga.canvas.dom.overlay;

                if (result) {
                    if (result.boxes) {
                        drawingCtx.clearRect(0, 0, parseInt(drawingCanvas.getAttribute("width")), parseInt(drawingCanvas.getAttribute("height")));
                        result.boxes.filter(function (box) {
                            return box !== result.box;
                        }).forEach(function (box) {
                            Quagga.ImageDebug.drawPath(box, { x: 0, y: 1 }, drawingCtx, { color: "green", lineWidth: 2 });
                        });
                    }

                    if (result.box) {
                        Quagga.ImageDebug.drawPath(result.box, { x: 0, y: 1 }, drawingCtx, { color: "#00F", lineWidth: 2 });
                    }

                    if (result.codeResult && result.codeResult.code) {
                        Quagga.ImageDebug.drawPath(result.line, { x: 'x', y: 'y' }, drawingCtx, { color: 'red', lineWidth: 3 });
                    }
                }
            });
        })
        .catch(function (err) {
            console.log("No se pudo acceder a la cámara: " + err);
        });
});

function cambiarEstilo() {
    var contenedor = document.getElementById("camera-container");
    if (contenedor.style.display === "none") {
        contenedor.style.display = "flex";
        contenedor.style.justifyContent = "center";
    } else {
        contenedor.style.display = "none";
    }
}

document.getElementById("scan-button").addEventListener("click", cambiarEstilo);