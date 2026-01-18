<div>
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <i class="fas fa-file-alt"></i> Ingreso de documento de compras
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label>Proveedor</label>
                    <select wire:model="purchase.provider_id" class="form-control">
                        <option value="">Seleccione proveedor</option>
                        @foreach ($providers as $provider)
                            <option value="{{ $provider->id }}">{{ $provider->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Fecha Compra</label>
                    <input type="date" wire:model="purchase.purchase_date" class="form-control">
                </div>
                <div class="col-md-2">
                    <label>Folio</label>
                    <input type="text" wire:model="purchase.folio" class="form-control">
                </div>
                <div class="col-md-2">
                    <label>Periodo Libro</label>
                    <input type="month" wire:model="purchase.period_book" class="form-control">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <label>Glosa</label>
                    <textarea wire:model="purchase.glosa" class="form-control"></textarea>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label>Tipo de Compra</label>
                    <select wire:model="purchase.purchase_type_id" class="form-control">
                        <option value="">Seleccione tipo</option>
                        @foreach ($purchaseTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <h5>Datos Proveedor</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <label>Giro</label>
                            <input type="text" value="{{ $providerData['giro'] ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Dirección</label>
                            <input type="text" value="{{ $providerData['direccion'] ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Comuna</label>
                            <input type="text" value="{{ $providerData['comuna'] ?? '' }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label>Ciudad</label>
                            <input type="text" value="{{ $providerData['ciudad'] ?? '' }}" class="form-control" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <h5>Detalle del documento</h5>
                    @foreach ($details as $index => $detail)
                        <div class="row mb-2">
                            <div class="col-md-2">
                                <label>#{{ $index + 1 }}</label>
                            </div>
                            <div class="col-md-2">
                                <select wire:model="details.{{ $index }}.purchase_concept_id" class="form-control">
                                    <option value="">Seleccione Concepto</option>
                                    @foreach ($purchaseConcepts as $concept)
                                        <option value="{{ $concept->id }}">{{ $concept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <input type="number" wire:model="details.{{ $index }}.quantity" class="form-control" min="1">
                            </div>
                            <div class="col-md-1">
                                <input type="text" wire:model="details.{{ $index }}.unit_measure" class="form-control">
                            </div>
                            <div class="col-md-1">
                                <input type="number" step="0.01" wire:model="details.{{ $index }}.unit_price" class="form-control">
                            </div>
                            <div class="col-md-1">
                                <input type="number" step="0.01" wire:model="details.{{ $index }}.discount_percent" class="form-control" placeholder="%">
                            </div>
                            <div class="col-md-1">
                                <input type="number" step="0.01" wire:model="details.{{ $index }}.discount_amount" class="form-control" placeholder="$">
                            </div>
                            <div class="col-md-1">
                                <input type="number" step="0.01" wire:model="details.{{ $index }}.total" class="form-control" readonly>
                            </div>
                            <div class="col-md-1">
                                <button type="button" wire:click="removeDetail({{ $index }})" class="btn btn-danger">X</button>
                            </div>
                        </div>
                    @endforeach
                    <button type="button" wire:click="addDetail" class="btn btn-primary mt-2">Agregar Detalle</button>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button wire:click="save" class="btn btn-success">Guardar</button>
                </div>
            </div>
            @if (session()->has('message'))
                <div class="alert alert-success mt-3">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </div>
</div>