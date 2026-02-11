<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SA DARARITH - Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;700;800&display=swap');
        
        :root {
            --soft-black: #0a0a0a; 
            --accent-cyan: #00f2ff;
            --accent-indigo: #6366f1;
            --glass: rgba(255, 255, 255, 0.03);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff; 
            color: var(--soft-black);
            overflow-x: hidden;
        }

        /* --- Scroll Animations --- */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- Profile Side Design --- */
        .profile-side {
            background-color: var(--soft-black);
            color: #ffffff;
            position: relative;
        }

        .hero-name {
            font-size: clamp(3.5rem, 8vw, 6rem);
            line-height: 0.85;
            letter-spacing: -0.05em;
            font-weight: 800;
            background: linear-gradient(to bottom right, #fff, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .profile-circle {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            padding: 5px;
            background: linear-gradient(45deg, var(--accent-cyan), var(--accent-indigo));
            box-shadow: 0 0 40px rgba(0, 242, 255, 0.2);
        }

        .profile-circle img {
            border-radius: 50%;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 4px solid var(--soft-black);
        }

        .tech-badge {
            background: var(--glass);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            font-weight: 700;
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
        }

        .tech-badge:hover {
            border-color: var(--accent-cyan);
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.4);
            transform: translateY(-3px);
        }

        /* --- Work Section Styling --- */
        .work-item {
            border-bottom: 1px solid #eee;
            padding: 4rem 0;
            transition: 0.5s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .work-item:hover {
            padding-left: 2rem;
            background: linear-gradient(90deg, #f8f9ff 0%, #fff 100%);
        }

        .work-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .form-input {
            background: transparent;
            border-bottom: 2px solid #eee;
            font-size: 1.2rem;
            font-weight: 600;
            width: 100%;
            padding: 1rem 0;
            outline: none;
            transition: 0.4s;
        }

        .form-input:focus {
            border-bottom-color: var(--accent-cyan);
            padding-left: 10px;
        }

        #projectModal .modal-container {
            background: #0f0f0f;
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }

        @media (min-width: 768px) {
            .sticky-panel { position: sticky; top: 0; height: 100vh; }
        }
    </style>
</head>
<body class="antialiased">

    <div class="flex flex-col md:flex-row min-h-screen">
        
        <div class="w-full md:w-5/12 profile-side sticky-panel p-10 md:p-16 lg:p-20 flex flex-col justify-between overflow-y-auto">
            <div class="relative z-10">
                <div class="profile-circle mb-10">
                    <img src="{{ asset('/images/rudy-pankow-jj-outer-banks.jpg') }}" alt="SA DARARITH">
                </div>

                <h1 class="hero-name uppercase mb-8">SA<br>DARARITH</h1>
                
                <div class="mb-14">
                    <p class="text-2xl md:text-3xl font-bold text-indigo-400 mb-6">ITE G10 | RUPP Student</p>
                    
                    <p class="text-xl md:text-2xl text-gray-300 leading-relaxed font-light mb-10">
                        Passionate Full-Stack Developer based in Phnom Penh. I specialize in building scalable web architectures and native mobile experiences. Currently exploring the intersection of AI and cloud computing.
                    </p>

                    <div class="space-y-12">
                        <section>
                            <h2 class="text-xs font-black uppercase tracking-[0.4em] text-gray-500 mb-6">Current Focus</h2>
                            <ul class="text-lg md:text-xl space-y-5 text-gray-200 font-medium">
                                <li class="flex items-center"><span class="text-cyan-400 mr-4 text-2xl">▹</span> Basic Laravel Microservices</li>
                                <li class="flex items-center"><span class="text-cyan-400 mr-4 text-2xl">▹</span> Machine Learning with Python</li>
                                <li class="flex items-center"><span class="text-cyan-400 mr-4 text-2xl">▹</span> UI/UX Motion Design</li>
                            </ul>
                        </section>

                        <section>
                            <h2 class="text-xs font-black uppercase tracking-[0.4em] text-gray-500 mb-6">Tech Stack</h2>
                            <div class="flex flex-wrap gap-3">
                                <span class="tech-badge">Laravel</span>
                                <span class="tech-badge">Tailwind</span>
                                <span class="tech-badge">JS</span>
                                <span class="tech-badge">PHP</span>
                                <span class="tech-badge">C++</span>
                                <span class="tech-badge">Java</span>
                                <span class="tech-badge">Python</span>
                            </div>
                        </section>
                        <section>
                            <h2 class="text-xs font-black uppercase tracking-[0.4em] text-gray-500 mb-6">APPLICATION</h2>
                            <div class="flex flex-wrap gap-3">
                                <span class="tech-badge">Visual Studio Code</span>
                                <span class="tech-badge">Andriod Studio</span>
                                <span class="tech-badge">XAMMP</span>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <div class="flex space-x-8 pt-10 border-t border-gray-900 text-3xl">
                <a href="#" class="hover:text-cyan-400 transition-colors"><i class="fab fa-github"></i></a>
                <a href="#" class="hover:text-cyan-400 transition-colors"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="hover:text-cyan-400 transition-colors"><i class="fas fa-envelope"></i></a>
            </div>
        </div>

        <div class="w-full md:w-7/12 p-12 md:p-24 bg-white">
            
            <section class="mb-40 reveal">
                <h2 class="text-xs font-black uppercase tracking-[0.9em] text-gray-1000 mb-16">Selected Work</h2>
                
                <div class="work-item group cursor-pointer" onclick="openModal('laravel')">
                    <div class="flex justify-between items-center text-left">
                        <div>
                            <h3 class="work-title">Laravel Core</h3>
                            <p class="text-gray-400 text-xl">Backend systems & API integration</p>
                        </div>
                        <i class="fas fa-arrow-right text-4xl opacity-0 group-hover:opacity-100 transition-all transform group-hover:translate-x-3"></i>
                    </div>
                </div>

                <div class="work-item group cursor-pointer" onclick="openModal('mobile')">
                    <div class="flex justify-between items-center text-left">
                        <div>
                            <h3 class="work-title">Mobile Dev</h3>
                            <p class="text-gray-400 text-xl">Android Studio Architecture</p>
                        </div>
                        <i class="fas fa-arrow-right text-4xl opacity-0 group-hover:opacity-100 transition-all transform group-hover:translate-x-3"></i>
                    </div>
                </div>
            </section>

            <section id="contact" class="reveal">
                <h2 class="text-xs font-black uppercase tracking-[0.9em] text-gray-1000 mb-16">Inquiry</h2>
                
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-16">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Full Name</label>
                            <input type="text" name="name" placeholder="" class="form-input" required>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Email Address</label>
                            <input type="email" name="email" placeholder="" class="form-input" required>
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Message</label>
                        <textarea name="message" rows="1" placeholder="IF YOU ARE INTEREST" class="form-input" required></textarea>
                    </div>
                    
                    <button type="submit" class="group relative inline-flex items-center justify-center px-12 py-6 font-black text-white bg-black overflow-hidden transition-all hover:bg-indigo-600">
                        <span class="relative uppercase tracking-widest">Send Message</span>
                    </button>
                </form>
            </section>

            <footer class="mt-40 text-gray-300 font-bold tracking-widest uppercase text-[11px] reveal">
                &copy; {{ date('Y') }} SA DARARITH &mdash; ITE G10 RUPP
            </footer>
        </div>
    </div>

    <div id="projectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-95 backdrop-blur-md p-4">
        <div class="modal-container w-full max-w-4xl p-10 md:p-16 relative rounded-xl shadow-2xl max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal()" class="absolute top-8 right-8 text-white text-4xl hover:text-cyan-400 transition-colors">&times;</button>
            <div id="modalContent"></div>
        </div>
    </div>

    <script>
        // --- Scroll Reveal Script ---
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('active');
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // --- Project Data ---
        const projectData = {
            laravel: {
                title: "Backend Systems",
                subtitle: "Laravel Core & API Architecture",
                description: "Built a high-performance backend infrastructure designed for scalability. This system manages complex data relationships and serves as the backbone for multiple client-side applications.",
                challenge: "Managing high-traffic API requests without server lag.",
                solution: "Implemented Redis caching and optimized database queries using Eloquent's 'Eager Loading' to reduce server load by 40%.",
                features: ["Custom Middleware", "RESTful API Design", "Eager Loading (Eloquent)", "JWT Authentication"],
                link: "https://github.com/yourusername/laravel-core"
            },
            mobile: {
                title: "Android Applications",
                subtitle: "Native Mobile Development",
                description: "Developed a native Android application using Java and Android Studio. The app features real-time data synchronization and a smooth, material design user interface.",
                challenge: "Synchronizing local data with the cloud while the user is offline.",
                solution: "Used the Room Database library for local storage and WorkManager to sync data automatically once an internet connection is restored.",
                features: ["Material Design", "Room Database (Offline)", "Retrofit API Integration", "Firebase Analytics"],
                link: "https://github.com/yourusername/mobile-dev"
            }
        };

        function openModal(type) {
            const data = projectData[type];
            const content = `
                <div class="space-y-8 text-left">
                    <div>
                        <h2 class="text-4xl md:text-6xl font-black uppercase mb-4 text-white">${data.title}</h2>
                        <p class="text-cyan-400 text-sm font-black tracking-widest uppercase mb-8">${data.subtitle}</p>
                        <p class="text-gray-400 text-xl leading-relaxed">${data.description}</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 border-t border-white border-opacity-10 pt-10">
                        <div>
                            <h4 class="text-xs font-black text-indigo-400 uppercase tracking-widest mb-4">The Challenge</h4>
                            <p class="text-gray-300 text-base leading-relaxed">${data.challenge}</p>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-cyan-400 uppercase tracking-widest mb-4">The Solution</h4>
                            <p class="text-gray-300 text-base leading-relaxed">${data.solution}</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-widest text-gray-500 mb-8">Key Features</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            ${data.features.map(f => `
                                <div class="bg-white bg-opacity-5 p-5 text-xs font-bold uppercase tracking-widest border border-white border-opacity-10 flex items-center">
                                    <span class="w-3 h-3 bg-indigo-500 mr-4 rounded-full shadow-[0_0_10px_#6366f1]"></span> ${f}
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    <div class="pt-8">
                        <a href="${data.link}" target="_blank" class="inline-flex items-center text-white font-black text-sm uppercase tracking-[0.2em] hover:text-cyan-400 transition-colors group">
                            View Project on GitHub 
                            <i class="fab fa-github ml-4 text-2xl transition-transform group-hover:scale-125"></i>
                        </a>
                    </div>
                </div>
            `;
            document.getElementById('modalContent').innerHTML = content;
            document.getElementById('projectModal').classList.remove('hidden');
            document.getElementById('projectModal').classList.add('flex');
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        }

        function closeModal() {
            document.getElementById('projectModal').classList.add('hidden');
            document.getElementById('projectModal').classList.remove('flex');
            document.body.style.overflow = 'auto'; // Re-enable scroll
        }

        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });
    </script>
</body>
</html>