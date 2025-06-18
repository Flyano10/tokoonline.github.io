@extends('layouts.app')

@section('content')
<div id="app">
    <catalog-component></catalog-component>
</div>
@endsection

@push('scripts')
<script>
    import Catalog from '../js/components/Catalog.vue'
    
    export default {
        components: {
            CatalogComponent: Catalog
        }
    }
</script>
@endpush 