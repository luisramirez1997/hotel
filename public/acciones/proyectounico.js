function observacion(id) {
    //    var resolutor = 0;
        var comentario = document.getElementById("comentario").value; 
        var data = {  id_proyecto:id,comentario:comentario , _token:token}; 
        
            $.ajax({
                type: 'POST',        
                url: '/proyectos/comentarios',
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


    function recibido(id) {
        Swal.fire({
            title: 'He recibido la documentacion para empezar mi resolución?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Recibido!',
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
                    url: '/proyectos/recibido/'+id,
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
    

    function asignar_resolutor (id) {
        //    var resolutor = 0;
            var resolutor = document.getElementById("id_resolutor").value; 
            var data = {  id_proyecto:id_proyecto,resolutor:resolutor , _token:token}; 
            // console.log(result);
            // console.log(data);
        
        
        Swal.fire({
            title: 'Asignando a nuevo resolut@r al proyecto?',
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
                    url: '/proyectos/resolutor',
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

        
        
function asignar_calidad (id) {
    //    var resolutor = 0;
        var calidad = document.getElementById("id_calidad").value; 
        var data = {  id_proyecto:id_proyecto,calidad:calidad , _token:token}; 
        // console.log(result);
        // console.log(data);
    
    
    Swal.fire({
        title: 'Asignando nuevo usuario Calidad al proyecto?',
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
                url: '/proyectos/calidad',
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


    function terminar(id) {
        Swal.fire({
            title: 'He Terminado su proyecto para ser revisado por calidad?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Terminado!',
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
                    url: '/proyectos/terminado/'+id,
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

    function eliminar2(id) {
        Swal.fire({
            title: 'Quiere eliminar este registro?',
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
                    url: '/proyectos/delete/'+id,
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


    
    function anular2(id) {
        Swal.fire({
            title: 'Quiere anular este proyecto?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Anular!',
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
                    url: '/proyectos/anular/'+id,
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
                msg_type('success','Tu registro  ha sido salvado','');
            }
        })
    }
     
 
    function activar2(id){

        Swal.fire({
            title: 'Reactivar Proyecto?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, activar!',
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
                    type: 'GET',
                    url: '/proyectos/activar/'+id,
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
    function urgencia(id) {

        var id_urgencia = document.getElementById("id_urgencia").value; 
        var data = { id_proyecto:id_proyecto,id_urgencia:id_urgencia , _token:token , id_cita:id_cita}; 

        console.log(data);
        Swal.fire({
            title: 'Cambiar tipo de urgencia del proyecto?',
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
                    url: '/proyectos/urgencia/'+id,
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
                msg_type('success','Tu registro  ha sido salvado','');
            }
        })
    }

    function eliminar3(id) {

        var data = { id_proyecto:id_proyecto , _token:token , id_cita:id_cita,  referencia_tramite:referencia_tramite}; 

        console.log(data);
        Swal.fire({
            title: 'Seguro de Eliminar diligencia y sus partidas?',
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
                    url: '/proyectos/eliminar_diligencias/'+id_proyecto,
                    data: data,
                    success: function(data) {
                        if (data.type == 'success'){
                            
                            autClose(data.title);
                            window.location.href = "/proyectos";
                            setTimeout(function(){ location.reload(); }, 5000);
                            
                        }else if(data.type == 'error'){ 
                            msg_type(data.type,data.title,'');
                        }
                    }   
                });
                
            }
            else if (result.dismiss === Swal.DismissReason.cancel) {
                msg_type('success','Tu registro  ha sido salvado','');
            }
        })
    }

        
    function pgr(id) {
        Swal.fire({
            title: 'Cambiaras estatus PGR?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Habilitar!',
            confirmButtonClass: 'btn btn-warning',
            cancelButtonText: 'Des Habilitar',
            cancelButtonClass: 'btn btn-danger ml-1',
            buttonsStyling: false,
            allowOutsideClick: function () {
                Swal.isLoading()
            },
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: 'GET',
                    url: '/proyectos/pgr/'+id,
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
                $.ajax({
                    type: 'GET',
                    url: '/proyectos/no_pgr/'+id,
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
        })
    }