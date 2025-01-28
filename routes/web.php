<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/', 'HomeController@index')->name('home');
Route::middleware(['auth'])->group(function ()
{
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/dashboard', 'HomeController@index')->name('dashboard');


    //Projects
    Route::get('proyectos/index/{estado?}', 'ProjectController@index')->name('projects.index');
    Route::get('proyectos/create', 'ProjectController@create')->name('projects.create');
    Route::get('modificar-proyecto/{code}', 'ProjectController@edit')->name('projects.edit');
    Route::post('projects/store', 'ProjectController@store')->name('projects.store');
    Route::put('projects/{update}', 'ProjectController@update')->name('projects.update');
    Route::post('projects/delete', 'ProjectController@destroy')->name('projects.destroy');
	Route::post('project/cargaportrozos', 'ProjectController@cargaPorTrozos')->name('projects.carga_por_trozos');
	
    Route::post('projects/parse_excel_step01', 'ProjectController@parse_excel_step01')->name('projects.parse_excel_step01');


    //Gestión proyectos
    Route::get('gestion-proyecto/{code}', 'ProjectController@gestion_proyecto_tree')->name('projects.gestion_proyecto_tree');
    Route::get('revisar-contenido-proyecto/{code}', 'ProjectController@revision_contenido_proyecto')->name('projects.revision.contenido');


    //Gestión actividad
    Route::get('informe-venta-gastos/{code}', 'ProjectController@inf_venta_gastos')->name('projects.inf_venta_gastos');
    Route::post('guardar-informe-venta-gastos-action', 'ProjectController@inf_venta_gastos_update_action')->name('projects.inf_venta_gastos_update_action');
    Route::post('version-action', 'ProjectController@save_version')->name('projects.save_version');
    Route::post('datos-version', 'ProjectController@datos_version')->name('projects.datos_version');
    Route::get('gestion-proyecto-partidas/{code}', 'ProjectController@gestion_proyecto_partidas_tree')->name('projects.gestion_proyecto_partidas_tree');
    Route::get('gestion-proyecto-tipologias/{code}', 'ProjectController@gestion_proyecto_tipologias_tree')->name('projects.gestion_proyecto_tipologias_tree');
    Route::get('gestion-proyecto-proveedores/{code}', 'ProjectController@gestion_proyecto_proveedores_tree')->name('projects.gestion_proyecto_proveedores_tree');
    Route::post('suppliers-typologies', 'ProjectController@suppliers_typologies')->name('projects.selected_tipologies');
    Route::post('get-certification-data', 'ProjectController@getCertificationData')->name('projects.get_certification_data');
    Route::post('approve-supplier', 'ProjectController@approveSupplier')->name('projects.accept_supplier');


    Route::post('guardar-informe-venta-gastos-action', 'ProjectController@inf_venta_gastos_update_action')->name('projects.inf_venta_gastos_update_action');
    Route::post('contenido/update-row', 'ProjectController@update_row_contenido')->name('projects.update_row_contenido');
    Route::put('contenido/update-row-action', 'ProjectController@update_row_contenido_action')->name('projects.update_row_contenido_action');
    Route::post('contenido/attach-file', 'ProjectController@attach_file')->name('projects.attach_file');
    Route::put('contenido/attach-file-action', 'ProjectController@attach_file_action')->name('projects.attach_file_action');
    Route::put('contenido/update-row-action', 'ProjectController@update_row_contenido_action')->name('projects.update_row_contenido_action');

    Route::post('contenido/view_proposal_global', 'ProjectController@view_proposal_global')->name('projects.view_proposal_global');
    Route::post('contenido/view_proposal_global-action', 'ProjectController@view_proposal_global_action')->name('projects.view_proposal_global_action');

    Route::post('contenido/certifica_modal', 'ProjectController@certifica_modal')->name('projects.certifica_modal');


    Route::post('contenido/create-row', 'ProjectController@create_row_contenido')->name('projects.create_row_contenido');
    Route::put('contenido/create-row-action', 'ProjectController@create_row_contenido_action')->name('projects.create_row_contenido_action');

    Route::post('contenido/update-row-type-action', 'ProjectController@update_row_type')->name('projects.update_row_type');
    Route::post('contenido/update-suppliers-action', 'ProjectController@update_suppliers')->name('projects.update_suppliers');

    Route::post('contenido/update-suppliers-proposal', 'ProjectController@update_row_propuesta')->name('projects.update_row_propuesta');
    Route::put('contenido/update-suppliers-proposal-action', 'ProjectController@update_row_propuesta_action')->name('projects.update_row_propuesta_action');



    //Divisions
    Route::get('divisiones', 'DivisionController@index')->name('divisions.index');
    Route::get('divisiones/create', 'DivisionController@create')->name('divisions.create');
    Route::get('divisiones/{edit}', 'DivisionController@edit')->name('divisions.edit');
    Route::post('divisiones/store', 'DivisionController@store')->name('divisions.store');
    Route::put('divisiones/{update}', 'DivisionController@update')->name('divisions.update');
    Route::get('divisiones/delete/{delete}', 'DivisionController@destroy')->name('divisions.destroy');

    //Tipologies
    Route::get('tipologias', 'TypologyController@index')->name('typologies.index');
    Route::get('tipologias/create', 'TypologyController@create')->name('typologies.create');
    Route::get('tipologias/{edit}', 'TypologyController@edit')->name('typologies.edit');
    Route::post('tipologias/store', 'TypologyController@store')->name('typologies.store');
    Route::put('tipologias/{update}', 'TypologyController@update')->name('typologies.update');
    Route::get('tipologias/delete/{delete}', 'TypologyController@destroy')->name('typologies.destroy');
    Route::post('tipologias/order_update', 'TypologyController@order_update')->name('typologies.order_supplier');

    //Suppliers
    Route::get('proveedores', 'SupplierController@index')->name('suppliers.index');
    Route::get('proveedores/create', 'SupplierController@create')->name('suppliers.create');
    Route::get('proveedores/{edit}', 'SupplierController@edit')->name('suppliers.edit');
    Route::post('proveedores/store', 'SupplierController@store')->name('suppliers.store');
    Route::put('proveedores/{update}', 'SupplierController@update')->name('suppliers.update');
    Route::get('proveedores/delete/{delete}', 'SupplierController@destroy')->name('suppliers.destroy');

    //Technicals
    Route::get('tecnicos', 'TechnicalController@index')->name('technicals.index');
    Route::get('tecnicos/create', 'TechnicalController@create')->name('technicals.create');
    Route::get('tecnicos/{edit}', 'TechnicalController@edit')->name('technicals.edit');
    Route::post('tecnicos/store', 'TechnicalController@store')->name('technicals.store');
    Route::put('tecnicos/{update}', 'TechnicalController@update')->name('technicals.update');
    Route::get('tecnicos/delete/{delete}', 'TechnicalController@destroy')->name('technicals.destroy');

    //Emails
    Route::get('/email/{code}', 'EmailController@sendEmail')->name('send.email');

    //Excel
    Route::get('excel/export/{code}/{tipology}', 'ExcelController@export')->name('excel.export');

    //Descargar Archivos
    Route::get('/download_file/{url}', 'DownloadFileController@downloadFile')->where('url', '.*')->name('download_file');
});



//Supplier Landing
Route::get('/propuesta/{code}', 'ProposalController@index')->name('proposal.landing');
Route::post('/propuesta/enviar/{code}', 'ProposalController@store')->name('proposal.store');
Route::post('/propuesta/completo/{code}', 'ProposalController@store_all')->name('proposal.store_all');

Route::post('/propuesta/r/{code}', 'ProposalController@update_proposal_supplier')->name('proposals.update_proposal_supplier');
Route::post('/propuesta/modificar/{code}', 'ProposalController@update_action')->name('proposal.update_action');
