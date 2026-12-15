@extends('layouts')
@section('content')
    <nav class="navbar">
        <div class="container-fluid">
          <div class="navbar-header">
            <div class="logo-image">
              <img src="{{asset('images/logo-no-background.png')}}" class="img-fluid">
            </div>
          </div>
          <ul class="nav navbar-nav">
        <li class="active"><a href="#">Home</a></li>
        @if(Auth::guard('admin')->user())
            <li><a class="button" data-modal="Add Employee" style="cursor: pointer;">Add Watcher</a></li>
            <li><a href="{{route('WatcherList')}}" class="button"> Watchers List</a></li>
            <li><a href="{{route('AlertList')}}" class="button"> Alert List</a></li> 
            <li><a href="{{route('AddUser')}}" class="button">Add Users</a></li>
            <li><a href="{{route('UserList')}}" class="button"> Users List</a></li>
        @elseif(Auth::guard('watcher')->user())
            <li><a href="{{route('AlertList')}}" class="button"> Alert List</a></li> 
        @endif
          </ul>

      <ul class="nav navbar-nav navbar-right">
          @if(!Auth::guard('admin')->user() && !Auth::guard('watcher')->user())
              <li><a  class="button" data-modal="SubscribeAdmin" style="cursor: pointer;"><span class="glyphicon glyphicon-user"></span> Register Admin</a></li>
              <li><a  class="button" data-modal="Login" style="cursor: pointer;"><span class="glyphicon glyphicon-log-in"></span> Login</a></li>                       
          @endif

          @if(Auth::guard('admin')->user() || Auth::guard('watcher')->user())
              <li><a href="{{route('logout')}}" class="button" data-modal="Logout" style="cursor: pointer;">
              <span class="glyphicon glyphicon-log-out"></span> Logout</a></li>
          @endif
      </ul>

        </div>
    </nav>

    
      
    <div id="SubscribeAdmin" class="modal">
        <div class="modal-content">
          <div class="contact-form">
            <a class="close">&times;</a>
            <form action="{{route('admin.store')}}" method="post">
              @csrf
              <h1>Register Admin!</h1>
              <p>Please fill in this form to Register.</p>
              <div>
                <input class="fname" type="text" name="name" placeholder="User name" />
                <input type="email" name="email" placeholder="Email" />
                @if($errors->has('email'))
                <span class="text-danger">{{$errors->first('email')}}</span>
                @endif
                <input type="password" name="password" class="@error('password') is-invalid @enderror" placeholder="Password" />
                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
              <button type="submit" href="/">Submit</button>
            </form>
          </div>
        </div>
      </div>

      
    <div id="Login" class="modal">
        <div class="modal-content">
          <div class="contact-form">
            <a class="close">&times;</a>
                      
            @if($message= Session::get('success'))
            <div class="alert alert-info">
              {{$message}}
            </div>
            @endif
            
            <form action="{{route('login')}}" method="post">
              @csrf
              <h1>Log Now!</h1>
              <p>Please fill in this form to Log In.</p>
              <div>
                <select name="user_type">
                    <option value="admin">Admin</option>
                    <option value="watcher">Watcher</option>
                </select>
                <input class="fname" type="text" name="email" placeholder="Email" />
                @if($errors->has('email'))
                <span class="text-danger">{{$errors->first('email')}}</span>
                @endif
                <input type="password" name="password" placeholder="Password" />
                @if($errors->has('password'))
                <span class="text-danger">{{$errors->first('password')}}</span>
                @endif
             </div>
             <button type="submit" class="signupbtn">Log In</button>
            </form>
          </div>
        </div>
      </div>


      <div id="Add Employee" class="modal">
        <div class="modal-content">
          <div class="contact-form">
            <a class="close">&times;</a>
            <form action="{{route('add_watcher')}}" method="post">
            @csrf
              <h1>Add Employee</h1>
              <p>Please fill in this form to add an employee.</p>
              <div>
                <input  type="text" name="name" placeholder="Employee name" />
                <input type="email" name="email" placeholder="Email" />
                <input type="password" name="password" placeholder="Password" />
             </div>
             <button type="submit" href="/">Add The Employee</button>
            </form>
          </div>
        </div>
      </div>


    <div class="img">
        <img src="{{asset('images/HomeBackground.jpg')}}" width="100%" >
        <div class="center">
          <h1>MAKE YOUR TRIPS SAFE</h1>
          <h5>SUBSCRIBE THE BEST DROWSINESS DETECTION TECHNOLOGY</h5>
          <div class="button">
            <a class="btn btn-primary" href="#" role="button">KNOW MORE</a>
          </div>
        </div>
      </div>

    

<script>
    let modalBtns = [...document.querySelectorAll(".button")];
      modalBtns.forEach(function (btn) {
        btn.onclick = function () {
          let modal = btn.getAttribute("data-modal");
          document.getElementById(modal).style.display = "block";
        };
      });
      let closeBtns = [...document.querySelectorAll(".close")];
      closeBtns.forEach(function (btn) {
        btn.onclick = function () {
          let modal = btn.closest(".modal");
          modal.style.display = "none";
        };
      });
      window.onclick = function (event) {
        if (event.target.className === "modal") {
          event.target.style.display = "none";
        }
      };      
    </script>

  @endsection