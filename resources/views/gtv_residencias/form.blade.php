<div class="row">

    <div class="col-md-4">
        <label>No. Control</label>
        <input type="text" class="form-control" name="no_de_control" value="{{ old('no_de_control', $residencia->no_de_control ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label>Periodo</label>
        <input type="text" class="form-control" name="periodo" value="{{ old('periodo', $residencia->periodo ?? '') }}" required>
    </div>

    <div class="col-md-4">
        <label>Opción</label>
        <input type="text" class="form-control" name="opcion" value="{{ old('opcion', $residencia->opcion ?? '') }}" required>
    </div>

    <div class="col-md-6 mt-2">
        <label>Proyecto</label>
        <input type="text" class="form-control" name="proyecto" value="{{ old('proyecto', $residencia->proyecto ?? '') }}" required>
    </div>

    <div class="col-md-6 mt-2">
        <label>Número de Residentes</label>
        <input type="number" class="form-control" name="num_residentes" value="{{ old('num_residentes', $residencia->num_residentes ?? '') }}" required>
    </div>

    <hr class="mt-4">

    <div class="col-12"><h4>Datos de la Empresa</h4></div>

    <div class="col-md-6">
        <label>Nombre</label>
        <input type="text" class="form-control" name="nombre_empresa" value="{{ old('nombre_empresa', $residencia->nombre_empresa ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label>Giro</label>
        <input type="text" class="form-control" name="giro" value="{{ old('giro', $residencia->giro ?? '') }}" required>
    </div>

    <div class="col-md-4 mt-2">
        <label>RFC</label>
        <input type="text" class="form-control" name="rfc" value="{{ old('rfc', $residencia->rfc ?? '') }}" required>
    </div>

    <div class="col-md-8 mt-2">
        <label>Domicilio</label>
        <input type="text" class="form-control" name="domicilio_dependencia" value="{{ old('domicilio_dependencia', $residencia->domicilio_dependencia ?? '') }}" required>
    </div>

    <div class="col-md-4 mt-2">
        <label>Colonia</label>
        <input type="text" class="form-control" name="colonia_dependencia" value="{{ old('colonia_dependencia', $residencia->colonia_dependencia ?? '') }}" required>
    </div>

    <div class="col-md-4 mt-2">
        <label>C.P</label>
        <input type="text" class="form-control" name="cp_dependencia" value="{{ old('cp_dependencia', $residencia->cp_dependencia ?? '') }}" required>
    </div>

    <div class="col-md-4 mt-2">
        <label>Teléfono</label>
        <input type="text" class="form-control" name="tel_dependencia" value="{{ old('tel_dependencia', $residencia->tel_dependencia ?? '') }}" required>
    </div>

    <div class="col-md-4 mt-2">
        <label>Fax</label>
        <input type="text" class="form-control" name="fax_dependencia" value="{{ old('fax_dependencia', $residencia->fax_dependencia ?? '') }}">
    </div>

    <div class="col-12 mt-3">
        <label>Misión</label>
        <textarea class="form-control" name="mision" rows="3">{{ old('mision', $residencia->mision ?? '') }}</textarea>
    </div>

    <div class="col-md-6 mt-2">
        <label>Titular</label>
        <input type="text" class="form-control" name="titular" value="{{ old('titular', $residencia->titular ?? '') }}" required>
    </div>

    <div class="col-md-6 mt-2">
        <label>Puesto del Titular</label>
        <input type="text" class="form-control" name="puesto_titular" value="{{ old('puesto_titular', $residencia->puesto_titular ?? '') }}" required>
    </div>

</div>
