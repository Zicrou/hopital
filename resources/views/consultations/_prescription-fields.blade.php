@php
    $prescriptionRows = is_array($prescriptionRows) ? $prescriptionRows : [];
    $numericPrescriptionKeys = array_filter(array_keys($prescriptionRows), 'is_numeric');
    $nextPrescriptionIndex = $numericPrescriptionKeys === []
        ? 0
        : max(array_map('intval', $numericPrescriptionKeys)) + 1;
@endphp
<div class="form-row">
    <div class="section-label">Prescriptions</div>
    <div class="help">Ajoutez un libellé et un nombre pour chaque ligne.</div>
    <div id="prescription-rows">
        @foreach($prescriptionRows as $index => $prescription)
            <div class="grid two" data-prescription-row style="align-items:end; margin-top:14px">
                <div class="form-row">
                    <label for="prescription-label-{{ $index }}">Libellé *</label>
                    <input class="input" id="prescription-label-{{ $index }}" name="prescriptions[{{ $index }}][label]" value="{{ is_array($prescription) ? ($prescription['label'] ?? '') : '' }}" maxlength="255" required>
                    @if($errors->has("prescriptions.{$index}.label"))
                        <div class="error">{{ $errors->first("prescriptions.{$index}.label") }}</div>
                    @endif
                </div>
                <div class="form-row">
                    <label for="prescription-quantity-{{ $index }}">Nombre *</label>
                    <input class="input" type="number" id="prescription-quantity-{{ $index }}" name="prescriptions[{{ $index }}][quantity]" value="{{ is_array($prescription) ? ($prescription['quantity'] ?? '') : '' }}" min="1" max="2147483647" step="1" required>
                    @if($errors->has("prescriptions.{$index}.quantity"))
                        <div class="error">{{ $errors->first("prescriptions.{$index}.quantity") }}</div>
                    @endif
                </div>
                <button class="btn secondary small" type="button" data-remove-prescription>Supprimer cette ligne</button>
                @if($errors->has("prescriptions.{$index}"))
                    <div class="error">{{ $errors->first("prescriptions.{$index}") }}</div>
                @endif
            </div>
        @endforeach
    </div>
    
    @error('prescriptions')
        <div class="error">{{ $message }}</div>
    @enderror
    <template id="prescription-row-template">
        <div class="grid two" data-prescription-row style="align-items:end; margin-top:14px">
            <div class="form-row">
                <label data-label-for>Libellé *</label>
                <input class="input" data-label-input maxlength="255" required>
            </div>
            <div class="form-row">
                <label data-quantity-for>Nombre *</label>
                <input class="input" type="number" data-quantity-input min="1" max="2147483647" step="1" required>
            </div>
            <button class="btn secondary small" type="button" data-remove-prescription>Supprimer cette ligne</button>
        </div>
    </template>
    <button class="btn secondary small" id="add-prescription" type="button">＋ Ajouter une ligne de prescription</button>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prescriptionRows = document.getElementById('prescription-rows');
        const prescriptionTemplate = document.getElementById('prescription-row-template');
        const addPrescriptionButton = document.getElementById('add-prescription');
        let nextIndex = {{ $nextPrescriptionIndex }};

        addPrescriptionButton.addEventListener('click', () => {
            const index = nextIndex++;
            const row = prescriptionTemplate.content.cloneNode(true);
            const labelInput = row.querySelector('[data-label-input]');
            const quantityInput = row.querySelector('[data-quantity-input]');
            const label = row.querySelector('[data-label-for]');
            const quantity = row.querySelector('[data-quantity-for]');

            labelInput.id = `prescription-label-${index}`;
            labelInput.name = `prescriptions[${index}][label]`;
            label.htmlFor = labelInput.id;
            quantityInput.id = `prescription-quantity-${index}`;
            quantityInput.name = `prescriptions[${index}][quantity]`;
            quantity.htmlFor = quantityInput.id;

            prescriptionRows.appendChild(row);
        });

        prescriptionRows.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-remove-prescription]');

            if (removeButton) {
                removeButton.closest('[data-prescription-row]').remove();
            }
        });
    });
</script>
