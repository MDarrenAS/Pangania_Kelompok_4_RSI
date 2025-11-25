<footer class="relative pt-12 rounded-t-[60px] min-h-[400px]" style="background-color: rgba(217, 217, 217, 0.6);">
        <div>
        </div>
        <div class="mx-auto max-w-7xl px-4 lg:px-24 pb-24">
            <div class="relative flex flex-col gap-8 lg:flex-row lg:gap-16">
                <!-- Logo Column (Left) -->
                <div class="flex flex-col gap-4 lg:w-[280px] shrink-0">
                    <img src="{{ asset('images/LOGO 3.png') }}" alt="Logo" class="h-auto w-[231px] object-contain" />
                    <!-- App Store Badges -->
                    <div class="flex gap-2">
                        <img src="{{ asset('images/GETITONAPPSTORE.png') }}" alt="Get it on Apple Store" class="h-11 w-auto object-contain" />
                        <img src="{{ asset('images/getitongoogleplay.png') }}" alt="Get it on Google Play" class="h-11 w-auto object-contain" />
                    </div>
                    <p class="text-[12.5px] font-normal leading-normal text-black">Company # 490039-445, Registered with House of companies.</p>
                </div>

                <!-- Middle Section: Newsletter -->
                <div class="flex flex-1 flex-col gap-3">
                    <h3 class="text-[15px] font-bold leading-[36px] text-[#03081F]">Get Exclusive Deals in your Inbox</h3>
                    <div class="flex gap-2">
                        <input
                            type="email"
                            placeholder="youremail@gmail.com"
                            class="flex-1 max-w-[318px] rounded-full px-6 py-3 text-[12.5px] font-normal leading-[36px] placeholder:text-black/60 focus:outline-none"
                            style="background-color: #D9D9D9; color: rgba(0, 0, 0, 0.6);"
                        />
                        <button class="rounded-full px-8 py-3 text-[15px] font-medium text-white whitespace-nowrap" style="background-color: {{ auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()) ? '#F46448' : '#088080' }};">Subscribe</button>
                    </div>
                   <p class="text-[10.83px] font-normal leading-[36px] text-[#03081F]">
                    we wont spam, read our <a href="#" class="underline">email policy</a>
                    </p>
                    <!-- Social Icons -->
                    <div class="flex gap-3 mt-2">
                        <a href="#"><img src="{{ asset('images/Facebook.png') }}" alt="Facebook" class="h-9 w-9 object-contain" /></a>
                        <a href="#"><img src="{{ asset('images/Instagram (24).png') }}" alt="Instagram" class="h-9 w-9 object-contain" /></a>
                        <a href="#"><img src="{{ asset('images/TikTok.png') }}" alt="TikTok" class="h-9 w-9 object-contain" /></a>
                        <a href="#"><img src="{{ asset('images/Snapchat.png') }}" alt="Snapchat" class="h-9 w-9 object-contain" /></a>
                    </div>
                </div>

                <!-- Right Section: Legal Pages and Important Links -->
                <div class="flex flex-row gap-8 lg:gap-12">
                    <!-- Legal Pages Column -->
                    <div class="w-[200px] shrink-0">
                        <h3 class="mb-2 text-[15px] font-bold leading-[36px] text-[#03081F]">Legal Pages</h3>
                        <ul class="space-y-0 text-[12.5px] font-normal leading-[36px] text-black">
                            <li><a href="#" class="underline">Terms and conditions</a></li>
                            <li><a href="#" class="underline">Privacy</a></li>
                            <li><a href="#" class="underline">Cookies</a></li>
                            <li><a href="#" class="underline">Modern Slavery Statement</a></li>
                        </ul>
                    </div>

                    <!-- Important Links Column -->
                    <div class="w-[200px] shrink-0">
                        <h3 class="mb-2 text-[15px] font-bold leading-[36px] text-[#03081F]">Important Links</h3>
                        <ul class="space-y-0 text-[12.5px] font-normal leading-[36px] text-black">
                            <li><a href="#" class="underline">Get help</a></li>
                            <li><a href="#" class="underline">Add your restaurant</a></li>
                            <li><a href="#" class="underline">Sign up to deliver</a></li>
                            <li><a href="#" class="underline">Create a business account</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="absolute bottom-0 left-0 right-0 py-5" style="background-color: {{ auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()) ? '#F46448' : '#088080' }};">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 text-[12.5px] font-normal text-white lg:px-24">
                <p>Order.uk Copyright 2024, All Rights Reserved.</p>
                <p class="text-right">Privacy Policy &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Terms &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Pricing &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Do not sell or share my personal information</p>
            </div>
        </div>
    </footer>
