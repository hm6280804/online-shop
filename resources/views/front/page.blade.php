@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="#">Home</a></li>
                    <li class="breadcrumb-item">{{ $page->name }}</li>
                </ol>
            </div>
        </div>
    </section>

    @if ($page->slug == 'contact-us')
        <section class=" section-10">
            <div class="container">
                <div class="section-title mt-5 ">
                    <h2>{{ $page->name }}</h2>
                </div>   
            </div>
        </section>

    <section>
        <div class="container">          
            <div class="row">
                <div class="col-md-12">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                </div>
                <div class="col-md-6 mt-3 pe-lg-5">
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content.</p>
                    <address>
                    Cecilia Chapman <br>
                    711-2880 Nulla St.<br> 
                    Mankato Mississippi 96522<br>
                    <a href="tel:+xxxxxxxx">(XXX) 555-2368</a><br>
                    <a href="mailto:jim@rock.com">jim@rock.com</a>
                    </address>                    
                </div>

                <div class="col-md-6">
                    <form class="shake" role="form" method="post" id="contactForm" name="contactForm">
                        <div class="mb-3">
                            <label class="mb-2" for="name">Name</label>
                            <input class="form-control" id="name" type="text" name="name" data-error="Please enter your name">
                            <p></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="mb-2" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" data-error="Please enter your Email">
                            <p class="help-block with-errors"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label class="mb-2">Subject</label>
                            <input class="form-control" id="subject" type="text" name="subject" data-error="Please enter your message subject">
                            <p class="help-block with-errors"></p>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="mb-2">Message</label>
                            <textarea class="form-control" rows="3" id="message" name="message"  data-error="Write your message"></textarea>
                            <p class="help-block with-errors"></p>
                        </div>
                      
                        <div class="form-submit">
                            <button class="btn btn-dark" type="submit" id="form-submit"><i class="material-icons mdi mdi-message-outline"></i> Send Message</button>
                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                            <div class="clearfix"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @else
        <section class=" section-10">
        <div class="container">
            <h1 class="my-3">{{ $page->name }}</h1>
            
            {!! $page->content !!}
        </div>
    </section>
    @endif
    
@endsection

@section('customJs')
   <script>
        $("#contactForm").submit(function(event){
            event.preventDefault();
            $("#form-submit").prop('disabled', true);
            $.ajax({
                url: '{{ route("front.sendContactMail") }}',
                type: 'post',
                data: $(this).serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                },
                success: function(response){
                    $("#form-submit").prop('disabled', false);
                    if(response.status == true){
                        window.location.href = '{{ route('front.page', $page->slug) }}'
                    } else {
                        var errors = response.errors;
                        if(errors.name){
                            $("#name").siblings('p').addClass('text-danger').html(errors.name);
                        } else{
                            $("#name").siblings('p').removeClass('text-danger').html();
                        }

                        if(errors.email){
                            $("#email").siblings('p').addClass('text-danger').html(errors.email);
                        } else{
                            $("#email").siblings('p').removeClass('text-danger').html();
                        }

                        if(errors.subject){
                            $("#subject").siblings('p').addClass('text-danger').html(errors.subject);
                        } else{
                            $("#subject").siblings('p').removeClass('text-danger').html();
                        }
                    }
                }
            });
        });
   </script>
@endsection