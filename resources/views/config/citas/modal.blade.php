<!-- modal para agendar cita -->
<div class="modal fade text-left" id="agendar"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Selecciona una fecha</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                      				  <div class="modal-body">
                                                      {!! Form::open(['url'=>['/citas/agendar' ], 'method'=>'POST']) !!}
                                                      {!! Form::hidden('id_cita', $cita->id ) !!}
                                               
                                         


													<div class="col-md-12 form-group ">
														<label for="fecha_agendada">Fecha agendar</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('fecha_agendada',null,['class'=>'form-control datepicker','id'=>'fecha_agendada','placeholder'=>'Inicio','autocomplete'=>'off']) !!}
															<div class="form-control-position">
																<i class="bx bxs-calendar" id="view-icon"></i>
															</div>
														</div>
															@error('fecha_agendada')
															<p class="text-danger">{{ $message }}</p>
															@enderror
														</div>

														
														<div class="col-md-12 form-group">
														<label for="hora">Hora</label>
											
													
													
													<fieldset class="form-group position-relative has-icon-left">
														<!-- <input type="text" class="form-control pickatime-min-max" placeholder="Select Time"> -->
														{!! Form::text('hora',null,['class'=>'form-control pickatime-min-max','id'=>'hora', 'placeholder' =>'Seleccionar Hora']) !!}
														<div class="form-control-position">
															<i class='bx bx-time'></i>
														</div>
													</fieldset>
													
													@error('hora')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>

												<div class="modal-footer">
																<button type="submit" class="btn btn-primary ml-1">
																	<i class="bx bx-check d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Guardar</span>
																</button>

																<button type="button" class="btn btn-light-secondary" data-dismiss="modal">
																	<i class="bx bx-x d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Cancelar</span>
																</button>
																
																{!! Form::close() !!}
												</div>                                                                
                              </div>
                            </div>
	
							</div>

</div>


<!-- modal para añadir partida a cita -->
<div class="modal fade text-left" id="partida"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Añadiendo Partida</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
                                                      {!! Form::open(['url'=>['/partidas/create' ], 'method'=>'POST']) !!}
                                                      {!! Form::hidden('id_cita', $cita->id ) !!}
                                               
													  <div class="col-md-12 form-group">
														<label for="tramite">Tramite</label>
														<div class="position-relative has-icon-left">
															{!! Form::select('id_tramite',$tramites_cita,null,['class'=>'form-control','id'=>'id_tramite']) !!}
															<div class="form-control-position">
																<i class="bx bx-user-circle"></i>
															</div>
														</div>
														@error('id_tramite')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>
													<div class="col-md-12 form-group ">
														<label for="name">Nombre Segun Partida</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('nombre_segun_partida',null,['class'=>'form-control','id'=>'nombre_segun_partida', 'cols'=>'3','rows'=>'3','placeholder'=>'nombre segun referencia', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('nombre_segun_partida')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>


													<div class="row col-md-12 form-group">
												
												
													<div class="col-md-6 form-group">
														<label for="npartida">Partida #</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('id_npartida',null,['class'=>'form-control','id'=>'id_npartida','placeholder'=>'Partida']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>

															</div>
														</div>
														@error('id_npartida')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>

								
													<div class="col-md-6 form-group ">
														<label for="anio">Año</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('anio',null,['class'=>'form-control','id'=>'anio', 'cols'=>'3','rows'=>'3','placeholder'=>'Año', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('anio')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>
													
													
													<div class="col-md-6 form-group ">
														<label for="folio">Folio</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('folio',null,['class'=>'form-control','id'=>'folio', 'cols'=>'3','rows'=>'3','placeholder'=>'Folio', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('folio')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>
													<div class="col-md-6 form-group ">
														<label for="libro">Libro</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('libro',null,['class'=>'form-control','id'=>'libro', 'cols'=>'3','rows'=>'3','placeholder'=>'libro', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('libro')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>
													
</div>
 													
													<div class="col-md-12 form-group ">
														<label for="description">Breve Nota</label>
														<div class="position-relative has-icon-left">
															{!! Form::textarea('description',null,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'Breve nota', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('description')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>

													<div class="col-md-12 form-group ">
											

														<li class="d-inline-block mr-2 mb-1">
															<fieldset>
																<div class="custom-control custom-checkbox">
																	{!! Form::checkbox('partida_principal', 1, null, ['class'=> 'custom-control-input bg-secondary','readonly','id'=>'customColorCheck4']) !!}
																	<label class="custom-control-label" for="customColorCheck4">Partida Principal</label>
																</div>
															</fieldset>
														</li>

													</div>

										

												<div class="modal-footer">
																<button type="submit" class="btn btn-primary ml-1">
																	<i class="bx bx-check d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Guardar</span>
																</button>

																<button type="button" class="btn btn-light-secondary" data-dismiss="modal">
																	<i class="bx bx-x d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Cancelar</span>
																</button>
																
																{!! Form::close() !!}
												</div>                                                                
                              </div>
                            </div>
	
							</div>

</div>




<!-- modal para añadir adjunto a cita -->
<div class="modal fade text-left" id="adjunto"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Añadiendo Adjunto</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>

                                        <div class="modal-body">
													 {!! Form::open(['url'=>['documentos/create'], 'method'=>'post','files'=>'true']) !!}

                                                      {!! Form::hidden('id_cita', $cita->id ) !!}
                                               


													<div class="row col-md-12 form-group">


													<div class="col-md-12 form-group">
														<label for="tramite">Tramite</label>
														<div class="position-relative has-icon-left">
															{!! Form::select('id_tramite',$tramites,null,['class'=>'form-control','id'=>'id_tramite']) !!}
															<div class="form-control-position">
																<i class="bx bx-user-circle"></i>
															</div>
														</div>
														@error('id_tramite')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>

													
												
													<div class="col-md-12 form-group ">
														<label for="name">Nombre</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('name',null,['class'=>'form-control','id'=>'name','placeholder'=>'Nombre completo']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('name')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>


														

																	
														<div class="col-md-12 form-group ">
															<div class="row">
																		<div class="col-md-12 form-group ">
																			<label for="archivo">Archivo</label>
																			<input type="file" name="archivo" class="form-control">
																		</div>
														</div>
															@error('archivo')
															<p class="text-danger">{{ $message }}</p>
															@enderror
														</div>


												
													<div class="col-md-12 form-group ">
														<label for="description">Descripcion</label>
														<div class="position-relative has-icon-left">
															{!! Form::textarea('description',null,['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'descripcion']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('description')
														<p class="text-danger">{{ $message }}</p>
														@enderror
													</div>
																		
																		</div>


										

												<div class="modal-footer">
																<button type="submit" class="btn btn-primary ml-1">
																	<i class="bx bx-check d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Guardar</span>
																</button>

																<button type="button" class="btn btn-light-secondary" data-dismiss="modal">
																	<i class="bx bx-x d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Cancelar</span>
																</button>
																
																{!! Form::close() !!}
												</div>   

                             		    </div>
                            </div>
	
							</div>

</div>




<!-- modal para añadir los tramites de una cita -->
<div class="modal fade text-left" id="add-tramite"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Añade tus Tramites</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>

                                        <div class="modal-body">

													{!! Form::open(['url'=>['citas/mira'], 'method'=>'post', 'class'=>'contact-repeater']) !!}


                                                      {!! Form::hidden('id_cita', $cita->id ) !!}
                                               


													<div class="row col-md-12 form-group">


													<div class="content-body">
	<div class="col-md-12 col-12">


                        <!-- phone repeater -->


                                <div class="card-content">
                                    <div class="card-body">


                                            <div data-repeater-list="mis_tramites">
                                                <div class="row">
                                                    <div class="col-12 mb-2">
                                                        <button class="btn btn-icon rounded-circle btn-primary" type="button" data-repeater-create>
                                                            <i class="bx bx-plus"></i>
                                                        </button>
                                                        <span class="ml-1 font-weight-bold text-primary">Agregar Tramite</span>
                                                    </div>
   
                                                </div>
                                          
                                               
                                                <div class="row justify-content-between" data-repeater-item>
                                                    <div class="col-md-10 col-12 form-group d-flex align-items-center">
                                                        <i class="bx bx-file mr-1"></i>
														{!! Form::select('id_tramite',$all_tramites,null,['class'=>'form-control','id'=>'id_tramite']) !!}

                                                    </div>
    
                                         
                                                    <div class="col-md-1 col-12 form-group">
                                                        <button class="btn btn-icon btn-danger rounded-circle" type="button" data-repeater-delete>
                                                            <i class="bx bx-x"></i>
                                                        </button>

                                                    </div>
                                                </div>

                                            </div>
                                    </div>
                                </div>
                        <!-- /phone repeater -->
	</div>
</div>

													</div>


										

												<div class="modal-footer">
																<button type="submit" class="btn btn-primary ml-1">
																	<i class="bx bx-check d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Guardar</span>
																</button>

																<button type="button" class="btn btn-light-secondary" data-dismiss="modal">
																	<i class="bx bx-x d-block d-sm-none"></i>
																	<span class="d-none d-sm-block">Cancelar</span>
																</button>
																
																{!! Form::close() !!}
												</div>   

                             		    </div>
                            </div>
	
							</div>

</div>