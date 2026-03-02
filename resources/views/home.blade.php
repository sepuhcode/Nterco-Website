@extends('layouts.app')
@section('content')

<div class="">
            <img src="{{ asset('images/img-bg.png') }}" class="d-block w-100 " alt="...">
</div>
    

<div class="mx-2 " style="background-color: #EFEFEF">

   
    <div class="row justify-content-center d-none d-lg-flex mb-4 mt-4">
        <div class="col-lg-2 ">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
        <div class="col-lg-2">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
        <div class="col-lg-2">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
        <div class="col-lg-2">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
        <div class="col-lg-2">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
        <div class="col-lg-2">
        <div>
            <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
        </div>
        </div>
    </div>
    <div class="row justify-content-center d-none d-lg-flex mb-4">
        <div class="col-lg-2 ">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        </div>
        <div class="row justify-content-center d-none d-lg-flex">
        <div class="col-lg-2 ">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        <div class="col-lg-2">
            <div>
                <img src="{{ asset('images/Patria.png') }}"  style="display: inline"/>
            </div>
        </div>
        </div>

</div>
<div class="row">
    <img src="{{ asset('Images/') }}"/>
</div>

@endsection
@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY"></script>
<script>
    // begin accordion
    const imageContainer = document.querySelector(".image-accordion");

    // show image after load dom
    $(document).ready(function(){
        const imageUrl = "{{ asset('images/mampu-bersaing.png') }}";
        const imgElement = document.createElement("img");
        imgElement.src = imageUrl;
        imgElement.classList.add("img-fluid");
        imgElement.alt = `Image for Accordion Item #1`;

        imageContainer.innerHTML = "";
        imageContainer.appendChild(imgElement);
        imageContainer.style.display = "block";
    });

    // show image in accordion after click
    const accordionItems = document.querySelectorAll(".accordion-item");

    accordionItems.forEach((item, index) => {
        const button = item.querySelector(".accordion-button");
        const images = [
            "{{ asset('images/mampu-bersaing.png') }}",
            "{{ asset('images/mengikuti-perkembangan.png') }}",
            "{{ asset('images/membina-tempat.png') }}",
            "{{ asset('images/menjalin hub.png') }}",
        ];

        button.addEventListener("click", () => {
            const imageUrl = images[index];
            const imgElement = document.createElement("img");
            imgElement.src = imageUrl;
            imgElement.classList.add("img-fluid");
            imgElement.alt = `Image for Accordion Item #${index + 1}`;

            imageContainer.innerHTML = "";
            imageContainer.appendChild(imgElement);
            imageContainer.style.display = "block";
        });
    });
    // end accordion
</script>
@endsection

