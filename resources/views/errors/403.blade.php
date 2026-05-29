<h3>@lang('general.Sorry, but you dont have permission to perform this action.')</h3>
<!-- print taceback if debug mode is enabled -->
@if (config('app.debug'))
    <pre>{{ $exception->getTraceAsString() }}</pre>
@endif