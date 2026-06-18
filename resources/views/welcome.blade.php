<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'MAGERWA Fleet') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
                @layer theme{:root,:host{--font-sans:'Instrument Sans',ui-sans-serif,system-ui,sans-serif;--color-black:#000;--color-white:#fff;--spacing:.25rem;--radius-sm:.25rem;--radius-md:.375rem;--radius-lg:.5rem;}}
                @layer base{*,:after,:before{box-sizing:border-box;border:0 solid;margin:0;padding:0}html{line-height:1.5;font-family:var(--font-sans),sans-serif;}body{background-color:#fdfdfc;color:#1b1b18;}input{border:1px solid #dbdbd7;padding:0.5rem;border-radius:var(--radius-sm);width:100%;margin-bottom:0.75rem;background:transparent;}input:focus{outline:none;border-color:#1b1b18;}button{cursor:pointer;}}
            </style>
        @endif
        
        <style>
            .form-input {
                width: 100%;
                padding: 10px 14px;
                border: 1px solid #e3e3e0;
                border-radius: 6px;
                background-color: #fdfdfc;
                font-size: 14px;
                margin-top: 4px;
                margin-bottom: 12px;
                color: #1b1b18;
            }
            .dark .form-input {
                border-color: #3E3E3A;
                background-color: #161615;
                color: #EDEDEC;
            }
            .btn-primary {
                width: 100%;
                padding: 10px;
                background-color: #1b1b18;
                color: #fff;
                font-weight: 500;
                border-radius: 6px;
                text-align: center;
                transition: all 0.2s;
            }
            .btn-primary:hover {
                background-color: #000;
            }
            .dark .btn-primary {
                background-color: #eeeeec;
                color: #1C1C1A;
            }
            .dark .btn-primary:hover {
                background-color: #fff;
            }
            .error-box {
                background-color: #fff2f2;
                color: #f53003;
                padding: 10px;
                border-radius: 6px;
                margin-bottom: 15px;
                font-size: 13px;
                border: 1px solid #f5300330;
            }
            .dark .error-box {
                background-color: #1D0002;
                color: #FF4433;
                border-color: #f6150030;
            }
        </style>
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        
        @if ($errors->any())
            <div class="w-full lg:max-w-4xl max-w-[335px] error-box">
                <p class="font-medium">Please correct the highlighted errors below:</p>
            </div>
        @endif

        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow">
            <main class="flex max-w-[335px] w-full flex-col lg:max-w-4xl lg:flex-row gap-6">
                
                <div class="text-[13px] leading-[20px] flex-1 p-6 lg:p-12 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-lg">
                    <h1 class="mb-1 font-medium text-lg text-[#1b1b18] dark:text-white">Welcome Back</h1>
                    <p class="mb-6 text-[#706f6c] dark:text-[#A1A09A]">Log into your manager account access portal.</p>
                    
                    <form action="/login" method="POST">
                        @csrf
                        
                        <div>
                            <label class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Email Address</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                            @error('email') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Password</label>
                            <input type="password" name="password" class="form-input" required>
                        </div>

                        <button type="submit" class="btn-primary mt-2">Sign In</button>
                    </form>
                </div>

                <div class="text-[13px] leading-[20px] flex-1 p-6 lg:p-12 bg-white dark:bg-[#161615] dark:text-[#EDEDEC] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-lg">
                    <h1 class="mb-1 font-medium text-lg text-[#1b1b18] dark:text-white">Register Portal</h1>
                    <p class="mb-6 text-[#706f6c] dark:text-[#A1A09A]">Create a new administrative manager profile.</p>
                    
                    <form action="/register" method="POST">
                        @csrf
                        
                        <div>
                            <label class="font-medium">Full Name</label>
                            <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                            @error('name') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="font-medium">Email Address</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                            @error('email') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-3">
                            <div class="flex-1">
                                <label class="font-medium">Phone Number</label>
                                <input type="text" name="phone" class="form-input" placeholder="078..." value="{{ old('phone') }}" required>
                                @error('phone') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex-1">
                                <label class="font-medium">National ID</label>
                                <input type="text" name="national_id" class="form-input" placeholder="1199..." value="{{ old('national_id') }}" required>
                                @error('national_id') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="font-medium">Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Min. 6 characters" required>
                            @error('password') <span class="text-[#f53003] dark:text-[#FF4433] block -mt-2 mb-2">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn-primary mt-2">Create Account</button>
                    </form>
                </div>

            </main>
        </div>
    </body>
</html>