<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Gallery App | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        .mobile-view {
            display: block;
        }

        .desktop-view {
            display: none;
        }

        @media (min-width: 768px) {
            .mobile-view {
                display: none;
            }

            .desktop-view {
                display: block;
            }
        }

        .shake-error {
            animation: shake 0.5s;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

      .gallery-gradient {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        /* Changed from blue gradient to indigo-to-purple gradient */
    }

        .form-group {
            transition: all 0.3s ease;
        }

        .form-group:focus-within {
            transform: translateY(-2px);
        }

        .toggle-form {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-form:hover {
            transform: translateY(-2px);
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 20px;
        }

        .grid-item {
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 8px;
        }

        .grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .grid-item:hover img {
            transform: scale(1.1);
        }

        .error-message {
            z-index: 999;
            position: fixed;

            right: 0;
            width: 300px;
            padding: 15px;
            background-color: #DCFCE7;
            /* Changed to light purple */
            color: #15803D;
            /* Changed to deep purple text */
            border: 1px solid #DCFCE7;
            /* Changed to medium purple */
            border-radius: 5px;
            animation: slideIn 1s ease-out;
            display: none;
            border-left: 8px solid #22C55E;
            /* Changed to vibrant purple */
        }




        @keyframes slideIn {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(0);
            }
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-0 md:p-4">


    @if(session('success'))
        <div id="errorBox" class="error-message  bottom-5 md:bottom-2.5 ">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div id="errorBox" class="error-message">
            {{ session('error') }}
        </div>
    @endif


    <!-- Mobile App-like View -->
    <div class="block md:hidden mobile-view w-full h-screen flex flex-col">
        <!-- App Header with Gradient Background -->
        <div class="gallery-gradient p-6 text-white flex flex-col items-center justify-center" style="height: 30vh;">
            <div
                class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-4 shadow-lg overflow-hidden">
                <i class="fas fa-camera-retro text-3xl text-blue-500"></i>
            </div>
            <h1 class="text-2xl font-bold mb-1">Gallery App</h1>
            <p class="text-white text-opacity-90 hidden md:block lg:block">Capture & Share Memories</p>
        </div>

        <!-- Form Container with Curved Top -->
        <div class="bg-white rounded-t-3xl -mt-8 flex-grow p-6 pt-8 shadow-lg">
            <!-- Login Form (default visible) -->
            <div id="mobileLoginFormContainer">
                @if($errors->any())
                    <div id="mobileErrorMessage"
                        class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg animate__animated animate__shakeX">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span id="mobileErrorText">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form id="mobileLoginForm" method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <!-- Email Field -->
                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="mobileEmail" name="email"
                                class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="your@email.com" value="{{ old('email') }}" required
                                style="background-color: #f8f9fa;">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="mobilePassword" name="password"
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="••••••••" required style="background-color: #f8f9fa;">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i id="mobileTogglePassword" class="fas fa-eye text-gray-400 cursor-pointer"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="mobileLoginBtn"
                        class="w-full gallery-gradient hover:opacity-90 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-200 mt-6">
                        <span id="mobileBtnText">Sign In</span>
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </form>

                <!-- Switch to Register -->
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">Don't have an account?
                        <span id="mobileShowRegister" class="text-blue-600 font-medium toggle-form">Register here</span>
                    </p>
                </div>
            </div>

            <!-- Register Form (hidden by default) -->
            <!-- <div id="mobileRegisterFormContainer" class="hidden">
                <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Create Account</h2>

                <form id="mobileRegisterForm" method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="mobileRegName" name="name"
                                class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Your Name" required style="background-color: #f8f9fa;">
                            <span id="mobileRegNameError" class="text-red-500 text-sm"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="mobileRegEmail" name="email" id="mobileRegEmail"
                                class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="your@email.com" required style="background-color: #f8f9fa;">
                            <span id="mobileRegEmailError" class="text-red-500 text-sm"></span>

                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="mobileRegPassword" name="password"
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="••••••••" required style="background-color: #f8f9fa;">
                            <span id="mobileRegPasswordError" class="text-red-500 text-sm"></span>

                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i id="mobileRegTogglePassword" class="fas fa-eye text-gray-400 cursor-pointer"></i>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-gray-700 text-sm font-medium mb-2">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" id="mobileRegPasswordConfirmation" name="password_confirmation"
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="••••••••" required style="background-color: #f8f9fa;">
                            <span id="mobileRegPasswordConfirmationError" class="text-red-500 text-sm"></span>

                        </div>

                    </div>

                    <button type="submit" id="mobileRegisterBtn"
                        class="w-full gallery-gradient hover:opacity-90 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-200 mt-6">
                        <span id="mobileRegBtnText">Create Account</span>
                        <i class="fas fa-user-plus ml-2"></i>
                    </button>
                </form>

                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">Already have an account?
                        <span id="mobileShowLogin" class="text-blue-600 font-medium toggle-form">Sign in here</span>
                    </p>
                </div>
            </div> -->



            <footer class="text-center text-xs text-gray-400 mt-8">
                © 2025 Gallery App | <a href="#" class="text-blue-500">Terms</a> | <a href="#"
                    class="text-blue-500">Privacy</a>
            </footer>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="desktop-view w-full max-w-5xl">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden flex animate__animated animate__fadeIn">
            <!-- Left Side - Gallery Preview -->
            <div class="hidden md:block md:w-1/2 gallery-gradient p-8 text-white">
                <div class="h-full flex flex-col justify-center">
                    <div class="mb-8">
                        <div
                            class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <i class="fas fa-images text-4xl text-blue-500"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-center mb-2">Gallery App</h2>
                        <p class="text-white text-opacity-90 text-center">Your personal photo gallery in the cloud</p>
                    </div>

                    <!-- Sample photo grid -->
                    <div class="photo-grid">
                        <div class="grid-item">
                            <img src="https://media.istockphoto.com/id/517188688/photo/mountain-landscape.jpg?s=612x612&w=0&k=20&c=A63koPKaCyIwQWOTFBRWXj_PwCrR4cEoOw2S9Q7yVl8="
                                alt="Nature">
                        </div>
                        <div class="grid-item">
                            <img src="https://images.pexels.com/photos/3278215/pexels-photo-3278215.jpeg?cs=srgb&dl=pexels-freestockpro-3278215.jpg&fm=jpg"
                                alt="Travel">
                        </div>
                        <div class="grid-item">
                            <img src="https://images.immediate.co.uk/production/volatile/sites/30/2020/08/chorizo-mozarella-gnocchi-bake-cropped-9ab73a3.jpg?quality=90&resize=700,636"
                                alt="Food">
                        </div>
                        <div class="grid-item">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSdD06dPE34DyzaUlT4hzFVRKGc8GqsFUB5Og&s"
                                alt="Architecture">
                        </div>
                        <div class="grid-item">
                            <img src="https://media.istockphoto.com/id/1480574526/photo/happy-multigenerational-people-having-fun-sitting-on-grass-in-a-public-park.webp?b=1&s=612x612&w=0&k=20&c=pFM42auh4hBX6Srn2JS8xiLOqWxo2nfC5_GSZMAh6y8="
                                alt="People">
                        </div>
                        <div class="grid-item">
                            <img src="https://t4.ftcdn.net/jpg/05/06/97/33/360_F_506973329_NCSJOKETJUZjIW8udBA5LWfZ9vep4kV1.jpg"
                                alt="Animals">
                        </div>
                    </div>

                    <div class="mt-8 text-center text-white text-opacity-80 text-sm">
                        <p>Join millions sharing their memories</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Forms -->
            <div class="w-full md:w-1/2 p-8">
                <!-- Login Form (default visible) -->
                <div id="desktopLoginFormContainer">
                    <div class="flex justify-center mb-6">
                        <div class="bg-blue-100 p-4 rounded-full">
                            <i class="fas fa-sign-in-alt text-blue-600 text-3xl"></i>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Welcome Back</h2>
                    <p class="text-gray-500 text-center mb-6">Sign in to access your gallery</p>

                    @if($errors->any())
                        <div id="desktopErrorMessage"
                            class="mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg animate__animated animate__shakeX">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span id="desktopErrorText">{{ $errors->first() }}</span>
                        </div>
                    @else
                        <div id="desktopErrorMessage"
                            class="hidden mb-4 p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg animate__animated animate__shakeX">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span id="desktopErrorText"></span>
                        </div>
                    @endif

                    <form id="desktopLoginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="desktopEmail" name="email"
                                    class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="your@email.com" value="{{ old('email') }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="desktopPassword" name="password"
                                    class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="••••••••" required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i id="desktopTogglePassword" class="fas fa-eye text-gray-400 cursor-pointer"></i>
                                </div>
                            </div>
                        </div>


                        <button type="submit" id="desktopLoginBtn"
                            class="w-full gallery-gradient hover:opacity-90 text-white font-medium py-3 px-4 rounded-xl shadow-lg transform hover:scale-[1.02] transition duration-200">
                            <span id="desktopBtnText">Sign In</span>
                            <i class="fas fa-arrow-right ml-2"></i>
                        </button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="text-sm text-gray-600">Don't have an account?
                            <span id="desktopShowRegister" class="text-blue-600 font-medium toggle-form">Create
                                one</span>
                        </p>
                    </div>


                </div>

                <!-- Register Form (hidden by default) -->
                <!-- <div id="desktopRegisterFormContainer" class="hidden">
                    <div class="flex justify-center mb-6">
                        <div class="bg-blue-100 p-4 rounded-full">
                            <i class="fas fa-user-plus text-blue-600 text-3xl"></i>
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Create Your Account</h2>
                    <p class="text-gray-500 text-center mb-6">Start sharing your memories today</p>

                    <form id="desktopRegisterForm" method="POST" action="{{ 'register' }}" class="space-y-4">
                        @csrf
                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Full Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                                <input type="text" id="desktopRegName" name="name" id="desktopRegName"
                                    class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Your Name" required>
                                <span id="desktopRegNameError" class="text-red-500 text-xs"></span>

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input type="email" id="desktopRegEmail" name="email" id="desktopRegEmail"
                                    class="w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="your@email.com" required>
                                <span id="desktopRegEmailError" class="text-red-500 text-xs"></span>

                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="desktopRegPassword" name="password"
                                    class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="••••••••" required>
                                <span id="desktopRegPasswordError" class="text-red-500 text-xs"></span>

                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i id="desktopRegTogglePassword"
                                        class="fas fa-eye text-gray-400 cursor-pointer"></i>

                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-gray-700 text-sm font-medium mb-2">Confirm Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="password" id="desktopRegPasswordConfirmation" name="password_confirmation"
                                    class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="••••••••" required>
                                <span id="desktopRegPasswordConfirmationError" class="text-red-500 text-xs"></span>

                            </div>
                        </div>

                        <div class="flex items-center mb-6">
                            <input type="checkbox" id="terms" name="terms"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" required>
                            <label for="terms" class="ml-2 block text-sm text-gray-700">
                                I agree to the <a href="#" class="text-blue-600">Terms</a> and <a href="#"
                                    class="text-blue-600">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" id="desktopRegisterBtn"
                            class="w-full gallery-gradient hover:opacity-90 text-white font-medium py-3 px-4 rounded-xl shadow-lg transform hover:scale-[1.02] transition duration-200">
                            <span id="desktopRegBtnText">Create Account</span>
                            <i class="fas fa-user-plus ml-2"></i>
                        </button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="text-sm text-gray-600">Already have an account?
                            <span id="desktopShowLogin" class="text-blue-600 font-medium toggle-form">Sign in
                                here</span>
                        </p>
                    </div>
                </div> -->
            </div>
        </div>

        <footer class="text-center text-xs text-gray-400 mt-8">
            © 2025 Gallery App | <a href="#" class="text-blue-500">Terms</a> | <a href="#"
                class="text-blue-500">Privacy</a> | <a href="#" class="text-blue-500">Help</a>
        </footer>
    </div>

<script src="assests/js/login.js"></script>
</body>

</html>