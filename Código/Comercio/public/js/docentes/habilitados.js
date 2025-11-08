function modificarDocente(id, nombres, apellidoPaterno, apellidoMaterno, dni, email, telefono, genero, direccion, estado) {
    document.getElementById('mid').value = id
    document.getElementById('mnombres').value = nombres
    document.getElementById('mapellidoPaterno').value = apellidoPaterno
    document.getElementById('mapellidoMaterno').value = apellidoMaterno
    document.getElementById('mdni').value = dni
    document.getElementById('memail').value = email
    document.getElementById('mtelefono').value = telefono
    document.getElementById('mgenero').value = genero
    document.getElementById('mdireccion').value = direccion
    document.getElementById('mestado').value = estado
}

function informacionDocente(nombres, apellidoPaterno, apellidoMaterno, dni, email, telefono, genero, direccion, estado) { 
    document.getElementById('inombres').value = nombres
    document.getElementById('iapellidoPaterno').value = apellidoPaterno
    document.getElementById('iapellidoMaterno').value = apellidoMaterno
    document.getElementById('idni').value = dni
    document.getElementById('iemail').value = email
    document.getElementById('itelefono').value = telefono
    document.getElementById('igenero').value = genero
    document.getElementById('idireccion').value = direccion
    document.getElementById('iestado').value = estado
}

function deshabilitarDocente(id, nombres, apellidoPaterno, apellidoMaterno) {
    document.getElementById("eId").value = id
    document.getElementById("mensajeDeshabilitarDocente").innerHTML = `${nombres} ${apellidoPaterno} ${apellidoMaterno}`
}

document.getElementById('buscador').addEventListener('input', function() {
    const searchValue = this.value.toLowerCase();
    const rows = document.querySelectorAll('#docentes-list tr');

    rows.forEach(row => {
        const rowText = row.innerText.toLowerCase();
        row.style.display = rowText.includes(searchValue) ? '' : 'none';
    });
});

// Formulario de registro de docente
$(document).ready(function() {
    $('#formRegistroDocente').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Registrando docente',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: 'registrar.php',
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

// Formulario de modificación de docente
$(document).ready(function() {
    $('#formModificarDocente').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Modificando docente',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: 'modificar.php',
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

// Formulario de deshabilitar docente
$(document).ready(function() {
    $('#formDeshabilitarDocente').on('submit', function(e) {
        e.preventDefault();
        
        // Mostrar loading mientras se procesa
        Swal.fire({
            title: 'Deshabilitando docente',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: 'deshabilitar.php',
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

// Limitador de DNI
$(document).ready(function () {
    $('#dni').on('input', function () {
        const dni = $(this).val();
        const dniPattern = /^\d{8}$/;
        if (dni.length == 0) {
            $('#dniError').text('');
            enableInputs();
        } else {
            if (!dniPattern.test(dni)) {
                $('#dniError').text('El DNI debe tener 8 dígitos y solo contener números.');
                disableInputs();
                return;
            } else {
                $('#dniError').text('');
            }

            if (dni.length === 8) {
                $.ajax({
                    type: "POST",
                    url: "../../../app/validations/docentes/verificarDNI.php",
                    data: {
                        dni: dni
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.success == 1) {
                            $('#dniError').text('El DNI ya existe. Por favor, ingrese uno diferente.');
                            disableInputs();
                        } else {
                            $('#dniError').text('');
                            enableInputs();
                        }
                    },
                    error: function () {
                        $('#dniError').text('Error al verificar el DNI.');
                    }
                });
            } else {
                enableInputs();
            }
        }
    });

    function disableInputs() {
        $('#formRegistroDocente input').not('#dni').prop('disabled', true);
        $('#formRegistroDocente select').prop('disabled', true);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', true);
    }

    function enableInputs() {
        $('#formRegistroDocente input').not('#dni').prop('disabled', false);
        $('#formRegistroDocente select').prop('disabled', false);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', false);
    }

    $('#formRegistroDocente').on('submit', function (e) {
        const dniError = $('#dniError').text();
        if (dniError) {
            e.preventDefault();
        }
    });
    $('#agregarDocente').on('hidden.bs.modal', function () {
        enableInputs();
        $('#dniError').text('');
        $('#miFormulario')[0].reset();
    });
});

//Limitador de correo electrónico
$(document).ready(function () {
    $('#email').on('input', function () {
        const email = $(this).val();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email.length == 0) {
            $('#emailError').text('');
            enableInputs();
        } else {
            if (!emailPattern.test(email)) {
                $('#emailError').text('Por favor, ingrese un email válido.');
                disableInputs();
                return;
            } else {
                $('#emailError').text('');
            }

            $.ajax({
                type: "POST",
                url: "../../../app/validations/docentes/verificarEmail.php",
                data: {
                    email: email
                },
                dataType: "json",
                success: function (response) {
                    if (response.success == 1) {
                        $('#emailError').text('El email ya existe. Por favor, ingrese uno diferente.');
                        disableInputs();
                    } else {
                        $('#emailError').text('');
                        enableInputs();
                    }
                },
                error: function () {
                    $('#emailError').text('Error al verificar el email.');
                }
            });
        }
    });

    function disableInputs() {
        $('#formRegistroDocente input').not('#email').prop('disabled', true);
        $('#formRegistroDocente select').prop('disabled', true);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', true);
    }

    function enableInputs() {
        $('#formRegistroDocente input').not('#email').prop('disabled', false);
        $('#formRegistroDocente select').prop('disabled', false);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', false);
    }

    $('#formRegistroDocente').on('submit', function (e) {
        const emailError = $('#emailError').text();
        if (emailError) {
            e.preventDefault();
        }
    });
    $('#agregarDocente').on('hidden.bs.modal', function () {
        enableInputs();
        $('#emailError').text('');
        $('#miFormulario')[0].reset();
    });
});

//Limitador de telefono
$(document).ready(function () {
    $('#telefono').on('input', function () {
        const telefono = $(this).val();
        const telefonoPattern = /^\d{9}$/;
        if (telefono.length == 0) {
            $('#telefonoError').text('');
            enableInputs();
        } else {
            if (!telefonoPattern.test(telefono)) {
                $('#telefonoError').text('Por favor, ingrese un telefono válido.');
                disableInputs();
                return;
            } else {
                $('#telefonoError').text('');
            }

            if (telefono.length === 9) {
                $.ajax({
                    type: "POST",
                    url: "../../../app/validations/docentes/verificarTelefono.php",
                    data: {
                        telefono: telefono
                    },
                    dataType: "json",
                    success: function (response) {
                        if (response.success == 1) {
                            $('#telefonoError').text('El telefono ya existe. Por favor, ingrese uno diferente.');
                            disableInputs();
                        } else {
                            $('#telefonoError').text('');
                            enableInputs();
                        }
                    },
                    error: function () {
                        $('#telefonoError').text('Error al verificar el Telefono.');
                    }
                });
            } else {
                enableInputs();
            }
        }
    });

    function disableInputs() {
        $('#formRegistroDocente input').not('#telefono').prop('disabled', true);
        $('#formRegistroDocente select').prop('disabled', true);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', true);
    }

    function enableInputs() {
        $('#formRegistroDocente input').not('#telefono').prop('disabled', false);
        $('#formRegistroDocente select').prop('disabled', false);
        $('#formRegistroDocente button[type="submit"]').prop('disabled', false);
    }

    $('#formRegistroDocente').on('submit', function (e) {
        const dniAgregarError = $('#telefonoError').text();
        if (dniAgregarError) {
            e.preventDefault();
        }
    });
    $('#agregarDocente').on('hidden.bs.modal', function () {
        enableInputs();
        $('#telefonoError').text('');
        $('#miFormulario')[0].reset();
    });
});

//Limitador de correo electrónico modificar
// $(document).ready(function () {
//     $('#memail').on('input', function () {
//         const email = $(this).val();
//         const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//         if (email.length == 0) {
//             $('#errorEmail').text('');
//             enableInputs();
//         } else {
//             if (!emailPattern.test(email)) {
//                 $('#errorEmail').text('Por favor, ingrese un email válido.');
//                 disableInputs();
//                 return;
//             } else {
//                 $('#errorEmail').text('');
//             }

//             $.ajax({
//                 type: "POST",
//                 url: "../../../app/validations/docentes/verificarEmail2.php",
//                 data: {
//                     email: email,
//                     id: $('#id').val()
//                 },
//                 dataType: "json",
//                 success: function (response) {
//                     if (response.success == 1) {
//                         $('#errorEmail').text('El email ya existe. Por favor, ingrese uno diferente.');
//                         disableInputs();
//                     } else {
//                         $('#errorEmail').text('');
//                         enableInputs();
//                     }
//                 },
//                 error: function () {
//                     $('#errorEmail').text('Error al verificar el email.');
//                 }
//             });
//         }
//     });

//     function disableInputs() {
//         $('#formModificarDocente input').not('#memail').prop('disabled', true);
//         $('#formModificarDocente select').prop('disabled', true);
//         $('#formModificarDocente button[type="submit"]').prop('disabled', true);
//     }

//     function enableInputs() {
//         $('#formModificarDocente input').not('#memail').prop('disabled', false);
//         $('#formModificarDocente select').prop('disabled', false);
//         $('#formModificarDocente button[type="submit"]').prop('disabled', false);
//     }

//     $('#formModificarDocente').on('submit', function (e) {
//         const emailError = $('#errorEmail').text();
//         if (emailError) {
//             e.preventDefault();
//         }
//     });

//     $('#editarDocente').on('hidden.bs.modal', function () {
//         enableInputs();
//         $('#errorEmail').text('');
//         $('#formulario_edit')[0].reset();
//     });
// });