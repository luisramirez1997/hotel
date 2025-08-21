
<!-- modal para editar partida a cita -->
<div class="modal fade text-left" id="partida"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Actualizando Partida Principal</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
				                                    	<!-- {!! Form::open(['url'=>['/proyectos/update_partida','id'=> $partida ?  $partida->id : null], 'method'=>'put']) !!} -->
				                                    	{!! Form::open(['url'=>['/proyectos/update_partida2'], 'method'=>'POST']) !!}

														{!! Form::hidden('id_partida', $partida ?  $partida->id : null) !!}
														{!! Form::hidden('id_proyecto', $proyecto->id) !!}

													
													<div class="col-md-12 form-group ">
														<label for="name">Nombre Segun Partida</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('nombre_segun_partida',$partida ?  $partida->nombre_segun_partida : 'SIN PARTIDA',['class'=>'form-control','id'=>'nombre_segun_partida', 'cols'=>'3','rows'=>'3','placeholder'=>'nombre segun referencia', 'required']) !!}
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
															{!! Form::text('id_npartida',$partida ?  $partida->npartida :'SIN PARTIDA',['class'=>'form-control','id'=>'id_npartida','placeholder'=>'Partida']) !!}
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
															{!! Form::text('anio',$partida ?  $partida->anio : 'SIN PARTIDA',['class'=>'form-control','id'=>'anio', 'cols'=>'3','rows'=>'3','placeholder'=>'Año', 'required']) !!}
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
															{!! Form::text('folio',$partida ?  $partida->folio :'SIN PARTIDA',['class'=>'form-control','id'=>'folio', 'cols'=>'3','rows'=>'3','placeholder'=>'Folio', 'required']) !!}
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
															{!! Form::text('libro',$partida ?  $partida->libro : 'SIN PARTIDA',['class'=>'form-control','id'=>'libro', 'cols'=>'3','rows'=>'3','placeholder'=>'libro', 'required']) !!}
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
															{!! Form::textarea('description',$partida ?  $partida->description : 'SIN PARTIDA',['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'Breve nota', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('description')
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
<div class="modal fade text-left" id="store_partida"  role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                         <div class="modal-dialog modal-dialog-scrollable" role="document">
                               <div class="modal-content">

                                                      <div class="modal-header">
                                                          <h3 class="modal-title" id="myModalLabel1">Añadiendo Partida Principal x</h3>
                                                          <button type="button" class="close rounded-pill" data-dismiss="modal" aria-label="Close">
                                                              <i class="bx bx-x"></i>
                                                          </button>
                                                      </div>
                                        <div class="modal-body">
				                                    	{!! Form::open(['url'=>['/proyectos/store_partida'], 'method'=>'post']) !!}

														{!! Form::hidden('referencia', $proyecto->referencia ) !!}
                                               
													
													<div class="col-md-12 form-group ">
														<label for="name">Nombre Segun Partida</label>
														<div class="position-relative has-icon-left">
															{!! Form::text('nombre_segun_partida',$partida ?  $partida->nombre_segun_partida : 'SIN PARTIDA',['class'=>'form-control','id'=>'nombre_segun_partida', 'cols'=>'3','rows'=>'3','placeholder'=>'nombre segun referencia', 'required']) !!}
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
															{!! Form::text('id_npartida',$partida ?  $partida->npartida :'SIN PARTIDA',['class'=>'form-control','id'=>'id_npartida','placeholder'=>'Partida']) !!}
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
															{!! Form::text('anio',$partida ?  $partida->anio : 'SIN PARTIDA',['class'=>'form-control','id'=>'anio', 'cols'=>'3','rows'=>'3','placeholder'=>'Año', 'required']) !!}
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
															{!! Form::text('folio',$partida ?  $partida->folio :'SIN PARTIDA',['class'=>'form-control','id'=>'folio', 'cols'=>'3','rows'=>'3','placeholder'=>'Folio', 'required']) !!}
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
															{!! Form::text('libro',$partida ?  $partida->libro : 'SIN PARTIDA',['class'=>'form-control','id'=>'libro', 'cols'=>'3','rows'=>'3','placeholder'=>'libro', 'required']) !!}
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
															{!! Form::textarea('description',$partida ?  $partida->description : 'SIN PARTIDA',['class'=>'form-control','id'=>'description', 'cols'=>'3','rows'=>'3','placeholder'=>'Breve nota', 'required']) !!}
															<div class="form-control-position">
																<i class="bx bx-list-ul" id="view-icon"></i>
															</div>
														</div>
														@error('description')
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
