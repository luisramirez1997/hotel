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
                                                      {!! Form::open(['url'=>['/citatorios/agendar_citasecundaria' ], 'method'=>'POST']) !!}
                                                      {!! Form::hidden('id_proyecto', $proyecto->id ) !!}
                                                      {!! Form::hidden('tipo_cita', $proyecto->tipo_modelo) !!}
                                               
                                         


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
