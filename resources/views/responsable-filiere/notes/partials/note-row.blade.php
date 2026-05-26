@php $prefix = 'notes[' . $index . ']'; @endphp
<div class="note-row border p-3 mb-3" data-index="{{ $index }}">
    <div class="form-row">
        <div class="form-group col-md-4">
            <label>Module</label>
            <select name="{{ $prefix }}[module_id]" class="form-control module-select" required>
                <option value="">-- Sélectionner --</option>
                @foreach($modules as $module)
                    <option value="{{ $module->id }}">{{ $module->nom }}</option>
                @endforeach

            </select>
        </div>

        <div class="form-group col-md-3">
            <label>Session</label>
            <select name="{{ $prefix }}[session]" class="form-control" required>
                <option value="normale">Normale</option>
                <option value="rattrapage">Rattrapage</option>
            </select>
        </div>

        <div class="form-group col-md-3">
            <label>Note</label>
            <input type="number" step="0.01" name="{{ $prefix }}[note]" class="form-control" required>
        </div>
    </div>

    <!-- zone dynamique pour les éléments de module -->
    <div class="elements-container"></div>
</div>
