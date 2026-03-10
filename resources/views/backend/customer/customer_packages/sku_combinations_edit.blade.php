<table class="table table-bordered aiz-table">
    <thead>
        <tr>
            <td class="text-center">{{ translate('Variant') }}</td>
            <td class="text-center" data-breakpoints="lg">{{ translate('Name') }}</td>
            <td class="text-center" data-breakpoints="lg">{{ translate('Value') }}</td>
            <td class="text-center" data-breakpoints="lg">{{ translate('Icon') }}</td>
        </tr>
    </thead>
    <tbody>
    @foreach($attributes as $key => $attribute)
    <tr class="variant">
        <td>
            <label for="" class="control-label">{{ $attribute->attribute_name }}</label>
        </td>
        <td>
            <input type="text" name="attribute_name[]" value="{{ $attribute->attribute_name }}" class="form-control">
        </td>
        <td>
            <input type="text" lang="en" name="attribute_value[]" value="{{ $attribute->attribute_value }}" class="form-control">
        </td>
        <td>
            <div class="input-group" data-toggle="aizuploader" data-type="image">
                <div class="input-group-prepend">
                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse') }}</div>
                </div>
                <div class="form-control file-amount text-truncate">{{ translate('Choose File') }}</div>
                <input type="hidden" name="attribute_icon[]" value="{{$attribute->attribute_icon}}" class="selected-files">
            </div>
            <div class="file-preview box sm">
            </div>
        </td>
    </tr>
    @endforeach
</tbody>

</table>
