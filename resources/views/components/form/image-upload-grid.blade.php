@props(['name' => 'images[]'])

<div class="image-upload-grid" data-image-upload>
    <input type="file" name="{{ $name }}" accept="image/*" multiple hidden data-image-input>

    <template data-image-tile-template>
        <div class="image-upload-grid__tile image-upload-grid__preview">
            <img src="" alt="معاينة">
            <button type="button" class="remove-btn"><i class="fa-solid fa-trash"></i></button>
        </div>
    </template>

    <div class="image-upload-grid__tile image-upload-grid__add" data-image-add-tile>
        <i class="fa-solid fa-plus"></i>
        <span style="font-size:.75rem;">إضافة صورة</span>
    </div>
</div>
