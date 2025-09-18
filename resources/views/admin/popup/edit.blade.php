@extends('admin.layout')

@section('title','Manage Popup')

@section('content')
<div class="breadcrumb-holder">
    <div class="container-fluid">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dash') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">{{ isset($popup) ? 'Edit Popup' : 'Add Popup' }}</li>
        </ul>
    </div>
</div>

<section>
    <div class="container-fluid">
        <header>
            <div class="row">
                <div class="col-md-7">
                    <h2 class="h3 display">{{ isset($popup) ? 'Edit Popup' : 'Add Popup' }}</h2>
                </div>
            </div>
        </header>

        <div class="card">
            <div class="card-body p-4">

                {{-- Show errors --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        {!! implode('', $errors->all('<div>:message</div>')) !!}
                    </div>
                @endif

                {{-- Success message --}}
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('popup.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        {{-- Popup 1 --}}
                        <div class="form-group col-sm-6">
                            <label for="title">Popup 1 Title <span class="text-danger">*</span></label>
                            <textarea id="title" name="title" class="form-control richtext">{{ old('title', $popup->title ?? 'WAIT! You’re Leaving Extra Savings Behind!') }}</textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="subtext">Popup 1 Subtext</label>
                            <textarea id="subtext" name="subtext" class="form-control richtext">{{ old('subtext', $popup->subtext ?? 'New customers like you get an extra 10% OFF.') }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Popup 2 --}}
                        <div class="form-group col-sm-6">
                            <label for="title2">Popup 2 Title</label>
                            <textarea id="title2" name="title2" class="form-control richtext">{{ old('title2', $popup->title2 ?? 'Thank you!') }}</textarea>
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="subtext2">Popup 2 Subtext</label>
                            <textarea id="subtext2" name="subtext2" class="form-control richtext">{{ old('subtext2', $popup->subtext2 ?? 'Use code NEW10EXTRA now — this bonus disappears in 5 minutes!') }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Button Color & Background --}}
                        <div class="form-group col-sm-6">
                            <label for="button_color">Button Color</label>
                            <input type="color" id="button_color" name="button_color" class="form-control" value="{{ old('button_color', $popup->button_color ?? '#ff9800') }}">
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="background_image">Background Image</label>
                            <input type="file" id="background_image" name="background_image" class="form-control">
                           
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-12">
                            <button class="btn btn-primary mr-2" type="submit">
                                <i class="fa fa-arrow-circle-up"></i> {{ isset($popup) ? 'Update' : 'Add' }}
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-circle-left"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Popup 1 Preview --}}
                <div class="mt-5">
                    <h4>Popup 1 Preview</h4>
                    <div id="popupPreview" style="position:relative;width:450px;background:#6a0dad;color:white;border-radius:10px;overflow:hidden;padding:20px;text-align:center;background-image:url('{{ !empty($popup->background_image) ? asset($popup->background_image) : '' }}');background-size:cover;background-position:center;">
                        <h3 id="previewTitle">{!! $popup->title ?? 'WAIT! You’re Leaving Extra Savings Behind!' !!}</h3>
                        <p id="previewSubtext">{!! $popup->subtext ?? 'New customers like you get an extra 10% OFF.' !!}</p>
                        <div style="margin-top:15px;display:flex;flex-direction:column;gap:10px;align-items:center;">
                            <input type="text" placeholder="Name" style="padding:10px;border:none;border-radius:5px;width:90%;">
                            <input type="text" placeholder="Phone Number" style="padding:10px;border:none;border-radius:5px;width:90%;">
                            <input type="email" placeholder="Email" style="padding:10px;border:none;border-radius:5px;width:90%;">
                            <button id="previewButton" style="background:{{ $popup->button_color ?? '#ff9800' }};color:white;border:none;padding:10px 15px;border-radius:5px;width:95%;">YES! I WANT A COUPON</button>
                        </div>
                    </div>
                </div>

                {{-- Popup 2 Preview --}}
                <div class="mt-5">
                    <h4>Popup 2 Preview</h4>
                    <div id="popupPreview2" style="position:relative;width:450px;background:#6a0dad;color:white;border-radius:10px;overflow:hidden;padding:20px;text-align:center;background-image:url('{{ !empty($popup->background_image) ? asset($popup->background_image) : '' }}');background-size:cover;background-position:center;">
                        <h3 id="previewTitle2">{!! $popup->title2 ?? 'Thank you!' !!}</h3>
                        <p id="previewSubtext2">{!! $popup->subtext2 ?? 'Use code NEW10EXTRA now — this bonus disappears in 5 minutes!' !!}</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


{{-- CKEditor 5 --}}
{{-- CKEditor 5 --}}
<!-- <script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script> -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/font/ckeditor.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Apply CKEditor to all .richtext textareas
    document.querySelectorAll('.richtext').forEach((textarea) => {
        ClassicEditor.create(textarea, {
           toolbar: [
        'heading','|',
        'bold','italic','underline','strikethrough',
        '|','fontColor','fontBackgroundColor',
        '|','bulletedList','numberedList',
        '|','alignment',
        '|','undo','redo'
    ],
            fontColor: {
                colors: [
                    { color: '#000000', label: 'Black' },
                    { color: '#FF0000', label: 'Red' },
                    { color: '#0000FF', label: 'Blue' },
                    { color: '#008000', label: 'Green' },
                    { color: '#FFA500', label: 'Orange' },
                    { color: '#800080', label: 'Purple' },
                    { color: '#FFFF00', label: 'Yellow' },
                    { color: '#FFFFFF', label: 'White' }
                ],
                columns: 5,
                documentColors: 12
            },
            fontBackgroundColor: {
                colors: [
                    { color: '#000000', label: 'Black' },
                    { color: '#FF0000', label: 'Red' },
                    { color: '#0000FF', label: 'Blue' },
                    { color: '#008000', label: 'Green' },
                    { color: '#FFA500', label: 'Orange' },
                    { color: '#800080', label: 'Purple' },
                    { color: '#FFFF00', label: 'Yellow' },
                    { color: '#FFFFFF', label: 'White' }
                ],
                columns: 5,
                documentColors: 12
            },
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4' },
                    { model: 'heading5', view: 'h5', title: 'Heading 5' },
                    { model: 'heading6', view: 'h6', title: 'Heading 6' },
                ]
            }
        }).then(editor => {
            // Live update preview
            editor.model.document.on('change:data', () => {
                let id = textarea.id;
                if(id === 'title') document.getElementById("previewTitle").innerHTML = editor.getData();
                if(id === 'subtext') document.getElementById("previewSubtext").innerHTML = editor.getData();
                if(id === 'title2') document.getElementById("previewTitle2").innerHTML = editor.getData();
                if(id === 'subtext2') document.getElementById("previewSubtext2").innerHTML = editor.getData();
            });
        }).catch(error => console.error(error));
    });

    // Button color live update
    document.getElementById("button_color").addEventListener("input", function() {
        document.getElementById("previewButton").style.backgroundColor = this.value;
    });

    // Background image live update
    document.getElementById("background_image").addEventListener("change", function(event) {
        const file = event.target.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
                document.getElementById("popupPreview").style.backgroundImage = `url(${e.target.result})`;
                document.getElementById("popupPreview2").style.backgroundImage = `url(${e.target.result})`;
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>

@endsection
