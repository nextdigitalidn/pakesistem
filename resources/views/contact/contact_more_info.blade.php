@php
    $custom_labels = json_decode(session('business.custom_labels'), true);
@endphp

@php
    $cf1_label = $custom_labels['contact']['custom_field_1'] ?? __('lang_v1.contact_custom_field1');
    $cf2_label = $custom_labels['contact']['custom_field_2'] ?? __('lang_v1.contact_custom_field2');
    $cf3_label = $custom_labels['contact']['custom_field_3'] ?? __('lang_v1.contact_custom_field3');
    $cf4_label = $custom_labels['contact']['custom_field_4'] ?? __('lang_v1.contact_custom_field4');
    $cf5_label = $custom_labels['contact']['custom_field_5'] ?? __('lang_v1.custom_field', ['number' => 5]);
    $cf6_label = $custom_labels['contact']['custom_field_6'] ?? __('lang_v1.custom_field', ['number' => 6]);
    $cf7_label = $custom_labels['contact']['custom_field_7'] ?? __('lang_v1.custom_field', ['number' => 7]);
    $cf8_label = $custom_labels['contact']['custom_field_8'] ?? __('lang_v1.custom_field', ['number' => 8]);
    $cf9_label = $custom_labels['contact']['custom_field_9'] ?? __('lang_v1.custom_field', ['number' => 9]);
    $cf10_label = $custom_labels['contact']['custom_field_10'] ?? __('lang_v1.custom_field', ['number' => 10]);
@endphp

@if(!empty($contact->custom_field1) && !empty($cf1_label) && trim($cf1_label) != '')
    <strong>{{ $cf1_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field1 }}
    </p>
@endif

@if(!empty($contact->custom_field2) && !empty($cf2_label) && trim($cf2_label) != '')
    <strong>{{ $cf2_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field2 }}
    </p>
@endif

@if(!empty($contact->custom_field3) && !empty($cf3_label) && trim($cf3_label) != '')
    <strong>{{ $cf3_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field3 }}
    </p>
@endif

@if(!empty($contact->custom_field4) && !empty($cf4_label) && trim($cf4_label) != '')
    <strong>{{ $cf4_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field4 }}
    </p>
@endif

@if(!empty($contact->custom_field5) && !empty($cf5_label) && trim($cf5_label) != '')
    <strong>{{ $cf5_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field5 }}
    </p>
@endif

@if(!empty($contact->custom_field6) && !empty($cf6_label) && trim($cf6_label) != '')
    <strong>{{ $cf6_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field6 }}
    </p>
@endif

@if(!empty($contact->custom_field7) && !empty($cf7_label) && trim($cf7_label) != '')
    <strong>{{ $cf7_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field7 }}
    </p>
@endif
@if(!empty($contact->custom_field8) && !empty($cf8_label) && trim($cf8_label) != '')
    <strong>{{ $cf8_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field8 }}
    </p>
@endif
@if(!empty($contact->custom_field9) && !empty($cf9_label) && trim($cf9_label) != '')
    <strong>{{ $cf9_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field9 }}
    </p>
@endif

@if(!empty($contact->custom_field10) && !empty($cf10_label) && trim($cf10_label) != '')
    <strong>{{ $cf10_label }}</strong>
    <p class="text-muted">
        {{ $contact->custom_field10 }}
    </p>
@endif