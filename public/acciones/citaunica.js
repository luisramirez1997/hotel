
function eliminar(id) {
    Swal.fire({
        title: 'Quiere eliminar esta Cita?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Eliminar!',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'GET',
                url: '/citas/delete/'+id,
                data: $(this).serialize(),
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        // setTimeout(function(){ location.reload(); }, 1500);
                        setTimeout(function(){ window.location.href = "/citas/detallecitas/"+data.redirect; }, 1500);

                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}


function finsubsanacion(id) {
    Swal.fire({
        title: 'Quiere Subsanar esta Cita?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Terminar!',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'GET',
                url: '/citas/finsubsanar/'+id,
                data: $(this).serialize(),
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        setTimeout(function(){ location.reload(); }, 1500);
                        // setTimeout(function(){ window.location.href = "/citas/detallecitas/"+data.redirect; }, 1500);

                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}


function finretiro(id) {
    Swal.fire({
        title: 'Se termino cita exitosamente?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Terminar!',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'GET',
                url: '/citas/finretiro/'+id,
                data: $(this).serialize(),
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        setTimeout(function(){ location.reload(); }, 1500);
                        // setTimeout(function(){ window.location.href = "/citas/detallecitas/"+data.redirect; }, 1500);

                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}

function validar(id) {
    Swal.fire({
        title: 'Cita pagada y documentos revisados que esten correctos?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, Validado!',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'GET',
                url: '/citas/validar/'+id,
                data: $(this).serialize(),
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        setTimeout(function(){ location.reload(); }, 2500);
                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}




function procesar(id) {

    var estado = document.getElementById("id_estado").value; 
    var data = {  estado:estado , _token:token}; 
    Swal.fire({
        title: 'Cambiar estado de cita?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'PUT',
                url: '/citas/estado/'+id,
                data: data,
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        setTimeout(function(){ location.reload(); }, 1500);
                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}

function no_validar(id) {
    Swal.fire({
        title: 'Documentación o pago Incompleto?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Correcto!',
        confirmButtonClass: 'btn btn-warning',
        cancelButtonText: 'Cancelar',
        cancelButtonClass: 'btn btn-danger ml-1',
        buttonsStyling: false,
        allowOutsideClick: function () {
            !Swal.isLoading()
        },
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                type: 'GET',
                url: '/citas/no_validar/'+id,
                data: $(this).serialize(),
                success: function(data) {
                    if (data.type == 'success'){
                        
                        autClose(data.title);
                        setTimeout(function(){ location.reload(); }, 1500);
                        
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });
            
        }
        else if (result.dismiss === Swal.DismissReason.cancel) {
            msg_type('success','Tu registro imaginario ha sido salvado','');
        }
    })
}


function add_partida(id){

    var data = {  id:id_cita, _token:token}; 
}




function asignar(id) {
//    var resolutor = 0;
    var resolutor = document.getElementById("id_resolutor").value; 
    var data = {  id:id_cita,resolutor:resolutor , _token:token}; 
    // console.log(result);
    // console.log(data);


Swal.fire({
    title: 'Asignando a resolut@r?',
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Si!',
    confirmButtonClass: 'btn btn-warning',
    cancelButtonText: 'Cancelar',
    cancelButtonClass: 'btn btn-info ml-1',
    buttonsStyling: false,
    allowOutsideClick: function () {
        !Swal.isLoading()
    },
}).then(function (result) {
    if (result.value) {
        $.ajax({
            type: 'POST',        
            url: '/citas/resolutor',
            data: data,
            success: function(data) {
                if (data.type == 'success'){
                    
                    autClose(data.title);
                    setTimeout(function(){ location.reload(); }, 1500);
                    
                }else if(data.type == 'error'){ 
                    msg_type(data.type,data.title,'');
                }
            }   
        });
        
    }
    else if (result.dismiss === Swal.DismissReason.cancel) {
        msg_type('success','Tu registro imaginario ha sido salvado','');
    }
})


}


function comentario(id) {
    //    var resolutor = 0;
        var comentario = document.getElementById("comentario").value; 
        var data = {  id_cita:id,comentario:comentario , _token:token}; 
        
            $.ajax({
                type: 'POST',        
                url: '/citas/comentarios',
                data: data,
                success: function(data) {
                    if (data.type == 'success'){      
                        
                        location.reload();                      
                       
                    }else if(data.type == 'error'){ 
                        msg_type(data.type,data.title,'');
                    }
                }   
            });    
    
    }


    function validar_diligencia(id) {
        Swal.fire({
            title: 'Diligencia Validada?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Validar!',
            confirmButtonClass: 'btn btn-warning',
            cancelButtonText: 'Eliminar Diligencia?',
            cancelButtonClass: 'btn btn-danger ml-1',
            buttonsStyling: false,
        
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: 'GET',
                    url: '/proyectos/validar/'+id,
                    data: $(this).serialize(),
                    success: function(data) {
                        if (data.type == 'success'){
                            
                            autClose(data.title);
                            setTimeout(function(){ location.reload(); }, 1500);
                            // setTimeout(function(){ window.location.href = "/citas/detallecitas/"+data.redirect; }, 1500);
    
                            
                        }else if(data.type == 'error'){ 
                            msg_type(data.type,data.title,'');
                        }
                    }   
                });
                
            }
            else if (result.dismiss === Swal.DismissReason.cancel) {

                $.ajax({
                    type: 'GET',
                    url: '/proyectos/tramite/eliminar/'+id,
                    data: $(this).serialize(),
                    success: function(data) {
                        if (data.type == 'success'){
                            
                            autClose(data.title);
                            setTimeout(function(){ location.reload(); }, 1500);
                            // setTimeout(function(){ window.location.href = "/citas/detallecitas/"+data.redirect; }, 1500);
    
                            
                        }else if(data.type == 'error'){ 
                            msg_type(data.type,data.title,'');
                        }
                    }   
                });


            }
        })
    }