<?php

namespace LaravelEnso\Forms\Attributes;

class Meta
{
    public const Mandatory = ['type'];

    public const Optional = [
        'options', 'multiple', 'custom', 'content', 'step', 'min', 'max', 'disabled', 'readonly',
        'hidden', 'source', 'format', 'altFormat', 'time', 'rows', 'placeholder', 'trackBy',
        'label', 'tooltip', 'symbol', 'precision', 'thousand', 'decimal', 'positive', 'negative',
        'zero', 'resize', 'translated', 'time12hr', 'disable-clear', 'objects', 'toolbar',
        'plugins', 'editor', 'taggable', 'searchMode', 'params', 'pivotParams', 'customParams',
    ];

    public const InputContent = [
        'text', 'number', 'email', 'password', 'encrypt', 'checkbox', 'switch', 'money', 'color',
    ];

    public const Types = [
        'input', 'select', 'datepicker', 'timepicker', 'textarea', 'wysiwyg',
    ];
}
