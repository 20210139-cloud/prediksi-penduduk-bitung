@if ($errors->has('error'))
<div class="flex flex-row items-center mt-1 mb-2 ml-1">
    <p class="error-icon"><span>!</span></p>
    <p class="ml-1 text-sm font-medium text-red-500">{{ $errors->first('error')}}</p>
</div>
@endif