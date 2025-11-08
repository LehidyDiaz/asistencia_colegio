function habilitarDocente(id, nombres, apellidoPaterno, apellidoMaterno) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeHabilitarDocente").innerHTML = `${nombres} ${apellidoPaterno} ${apellidoMaterno}`
}

document.getElementById('buscador').addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#docentes-list tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
    });
});

// Formulario de habilitar docente
$(document).ready(function() {
    $('#formHabilitarDocenteX').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Habilitando docente',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: 'habilitar.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                Swal.close(); // Cerrar el loading
                
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: response.message,
                        showConfirmButton: true,
                        confirmButtonText: 'Continuar',
                        confirmButtonColor: '#830001',
                        timer: 2000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'animated fadeInDown'
                        }
                    }).then((result) => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                        confirmButtonColor: '#dc3545'
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error al procesar la solicitud. Por favor, intente nuevamente.',
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    });
});
