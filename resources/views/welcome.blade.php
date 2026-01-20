<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Odontología Ciudad Jardín | Premium</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Open Sans', 'sans-serif'],
                        heading: ['Montserrat', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            purple: '#702cd5',
                            blue: '#009fe3',
                            green: '#8cc63f',
                            dark: '#1e293b',
                        }
                    },
                    animation: {
                        'ken-burns': 'kenBurns 25s ease-out infinite alternate',
                        'fade-in': 'fadeIn 1s ease-out forwards',
                    },
                    keyframes: {
                        kenBurns: {
                            '0%': { transform: 'scale(1)' },
                            '100%': { transform: 'scale(1.15)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    },
                    boxShadow: {
                        'glass': '0 4px 30px rgba(0, 0, 0, 0.1)',
                        'glow': '0 0 15px rgba(0, 159, 227, 0.3)',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Slider de Fondo */
        .hero-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 2s ease-in-out;
            z-index: -10;
        }
        .hero-slide.active {
            opacity: 1;
            animation: kenBurns 25s ease-out forwards;
        }

        /* Cristales y Efectos */
        .glass-nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }

        /* El efecto "Chispa" / Brillante en el texto */
        .text-gradient {
            background: linear-gradient(135deg, #009fe3 0%, #702cd5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); /* Sutil sombra para dar profundidad */
        }
    </style>
</head>
<body class="bg-white text-brand-dark antialiased overflow-x-hidden">

    <nav class="fixed w-full z-50 glass-nav transition-all duration-300 h-16 md:h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex justify-between items-center">
            <a href="#" class="flex items-center gap-2 group">
                <img src="/images/logo.png" alt="Logo CJ" class="h-10 md:h-12 w-auto object-contain transition-transform group-hover:scale-105">
            </a>

            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-600">
                <a href="#" class="text-brand-blue border-b-2 border-brand-blue pb-1">Inicio</a>
                <a href="#servicios" class="hover:text-brand-purple transition-colors">Tratamientos</a>
                <a href="#pacientes" class="hover:text-brand-purple transition-colors">Pacientes</a>
                <a href="#blog" class="hover:text-brand-purple transition-colors">Blog</a>
            </div>

            <a href="https://wa.me/573157197886" class="flex items-center gap-2 bg-brand-green text-white px-4 py-2 md:px-6 md:py-2.5 rounded-full text-xs md:text-sm font-bold shadow-lg hover:shadow-glow hover:-translate-y-0.5 transition-all">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                <span class="hidden md:inline">AGENDAR CITA</span>
                <span class="md:hidden">CITA</span>
            </a>
        </div>
    </nav>

    <div class="relative min-h-[90vh] md:min-h-screen flex items-center pt-16 overflow-hidden">
        
        <div id="hero-slider">
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1629909613654-28e377c37b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1600170311833-c2cf5280ce49?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1606811841689-23dfddce3e95?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');"></div>
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-transparent z-0"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 items-center">
            
            <div class="animate-fade-in pt-8 lg:pt-0">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-brand-blue/30 text-brand-blue text-[10px] md:text-xs font-bold uppercase tracking-widest mb-4 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-blue animate-pulse"></span>
                    Tecnología avanzada
                </div>
                
                <h1 class="font-heading text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-4 text-slate-800">
                    ODONTOLOGÍA DIGITAL, <br>
                    <span class="text-gradient">IMPLANTES Y ORTODONCIA</span>
                </h1>
                
                <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-8 max-w-md font-medium">
                    Tratamientos de alta precisión en Ciudad Jardín. Recupera tu confianza con especialistas certificados y tecnología sin dolor.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                    <a href="https://wa.me/573157197886" class="flex justify-center items-center px-6 py-3.5 bg-brand-blue text-white rounded-xl font-bold hover:bg-sky-600 transition-all shadow-glow hover:scale-105 text-sm uppercase tracking-wide">
                        Reserva tu Valoración
                    </a>
                    <a href="#servicios" class="flex justify-center items-center px-6 py-3.5 glass-card text-brand-dark rounded-xl font-bold hover:bg-white transition-all text-sm uppercase tracking-wide border border-slate-200">
                        Ver Galería
                    </a>
                </div>
            </div>

            <div class="relative h-[400px] lg:h-[500px] w-full hidden md:block animate-fade-in" style="animation-delay: 0.2s;">
                <div class="relative w-full h-full rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white glass-card p-2 group">
                    <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                            class="object-cover w-full h-full rounded-[1.8rem] transform group-hover:scale-105 transition-transform duration-[2s]">
                    
                    <div class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur px-4 py-3 rounded-xl shadow-lg flex items-center gap-3">
                         <div class="w-10 h-10 rounded-full bg-brand-green flex items-center justify-center text-white shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-brand-blue uppercase">Resultado Real</p>
                            <p class="text-xs font-bold text-slate-800">Diseño Digital de Sonrisa</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="servicios" class="py-16 md:py-24 relative z-20">
        <div class="absolute inset-0 bg-slate-50/50 -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="font-heading text-2xl md:text-3xl font-bold text-brand-dark mb-3 uppercase tracking-wide">Especialidades de Precisión</h2>
                <div class="h-1 w-16 bg-gradient-to-r from-brand-blue to-brand-green mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100 group">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-brand-blue mb-6 group-hover:scale-110 transition-transform">
                         <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-brand-dark mb-3 uppercase group-hover:text-brand-blue transition-colors">Implantología</h3>
                    <p class="text-sm text-slate-500 leading-relaxed mb-0">Recupera la funcionalidad con implantes de titanio guiados por ordenador.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100 group">
                    <div class="w-14 h-14 bg-lime-50 rounded-2xl flex items-center justify-center text-brand-green mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-brand-dark mb-3 uppercase group-hover:text-brand-green transition-colors">Ortodoncia</h3>
                    <p class="text-sm text-slate-500 leading-relaxed mb-0">Alineadores invisibles y brackets estéticos. Nadie notará tu tratamiento.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100 group">
                    <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-brand-purple mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-brand-dark mb-3 uppercase group-hover:text-brand-purple transition-colors">Estética Dental</h3>
                    <p class="text-sm text-slate-500 leading-relaxed mb-0">Diseño de sonrisa digital y blanqueamiento láser seguro.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="pacientes" class="py-16 md:py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
                <div>
                    <h2 class="font-heading text-2xl md:text-3xl font-bold text-brand-dark uppercase tracking-wide">Historias Reales</h2>
                    <p class="text-slate-500 mt-2 text-sm md:text-base">La confianza se construye con resultados.</p>
                </div>
                <a href="#" class="flex items-center gap-2 text-brand-purple text-sm font-bold hover:text-brand-blue transition-colors px-4 py-2 bg-slate-50 rounded-full">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg>
                    Ver en Instagram
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="relative aspect-[9/16] rounded-2xl overflow-hidden cursor-pointer group shadow-md border-2 border-white hover:border-brand-purple transition-colors">
                    <img src="https://images.unsplash.com/photo-1598256989800-fe5f95da9787?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent p-4 flex flex-col justify-end">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-6 h-6 rounded-full border border-white">
                            <span class="text-white text-[10px] font-bold">@mariapaula</span>
                        </div>
                        <p class="text-white font-bold text-xs">"Amé mi diseño 💜"</p>
                    </div>
                </div>
                 <div class="relative aspect-[9/16] rounded-2xl overflow-hidden cursor-pointer group shadow-md border-2 border-white hover:border-brand-green transition-colors">
                    <img src="https://images.unsplash.com/photo-1606811971618-4486d14f3f99?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent p-4 flex flex-col justify-end">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-6 h-6 rounded-full border border-white">
                            <span class="text-white text-[10px] font-bold">@carlos_g</span>
                        </div>
                        <p class="text-white font-bold text-xs">"Sin dolor 😎"</p>
                    </div>
                </div>
                 <div class="relative aspect-[9/16] rounded-2xl overflow-hidden cursor-pointer group shadow-md border-2 border-white hover:border-brand-blue transition-colors">
                    <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent p-4 flex flex-col justify-end">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="https://randomuser.me/api/portraits/women/65.jpg" class="w-6 h-6 rounded-full border border-white">
                            <span class="text-white text-[10px] font-bold">@laura.orto</span>
                        </div>
                        <p class="text-white font-bold text-xs">"Brackets ✨"</p>
                    </div>
                </div>
                <div class="relative aspect-[9/16] rounded-2xl overflow-hidden cursor-pointer border-2 border-dashed border-slate-200 flex flex-col items-center justify-center bg-slate-50 hover:bg-blue-50 transition-colors group">
                    <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-brand-blue group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </div>
                    <p class="text-brand-blue font-bold text-xs mt-2">Ver más</p>
                </div>
            </div>
        </div>
    </section>

    <section id="blog" class="py-16 md:py-24 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading text-xl md:text-2xl font-bold text-brand-dark mb-8 border-l-4 border-brand-green pl-4 uppercase">Lo más reciente</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <article class="group cursor-pointer flex md:block gap-4 items-center">
                    <div class="w-24 h-24 md:w-full md:h-48 overflow-hidden rounded-xl md:mb-4 shadow-sm shrink-0">
                        <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-brand-blue uppercase tracking-wider block mb-1">Salud Oral</span>
                        <h3 class="font-bold text-base md:text-lg text-slate-800 group-hover:text-brand-purple transition-colors leading-tight">¿Brackets o Alineadores?</h3>
                        <p class="text-xs md:text-sm text-slate-500 mt-1 hidden md:block">Descubre cuál es la mejor opción para ti.</p>
                    </div>
                </article>

                <article class="group cursor-pointer flex md:block gap-4 items-center">
                    <div class="w-24 h-24 md:w-full md:h-48 overflow-hidden rounded-xl md:mb-4 shadow-sm shrink-0">
                        <img src="https://images.unsplash.com/photo-1629909615184-74f495363b63?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-brand-green uppercase tracking-wider block mb-1">Tecnología</span>
                        <h3 class="font-bold text-base md:text-lg text-slate-800 group-hover:text-brand-purple transition-colors leading-tight">Escáner Intraoral 3D</h3>
                        <p class="text-xs md:text-sm text-slate-500 mt-1 hidden md:block">Medidas exactas en segundos.</p>
                    </div>
                </article>

                <article class="group cursor-pointer flex md:block gap-4 items-center">
                    <div class="w-24 h-24 md:w-full md:h-48 overflow-hidden rounded-xl md:mb-4 shadow-sm shrink-0">
                        <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-brand-purple uppercase tracking-wider block mb-1">Estética</span>
                        <h3 class="font-bold text-base md:text-lg text-slate-800 group-hover:text-brand-purple transition-colors leading-tight">Blanqueamiento Seguro</h3>
                        <p class="text-xs md:text-sm text-slate-500 mt-1 hidden md:block">Dientes blancos sin dañar el esmalte.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <footer class="bg-brand-dark text-white pt-12 pb-6 border-t-4 border-brand-blue relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-brand-blue/10 rounded-full blur-3xl -z-10"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div class="col-span-1">
                 <div class="flex items-center gap-2 mb-4 bg-white w-fit px-2 py-1 rounded shadow-lg">
                     <img src="/images/logo.png" class="h-6 w-auto">
                </div>
                <p class="text-slate-400 text-xs leading-relaxed mb-4 font-light">
                    Sonrisas impecables en Ciudad Jardín.
                </p>
            </div>

            <div class="hidden md:block">
                <h4 class="font-bold text-sm mb-4 text-white">Menú</h4>
                <ul class="space-y-2 text-slate-300 text-xs font-light">
                    <li><a href="#" class="hover:text-brand-blue transition">Tratamientos</a></li>
                    <li><a href="#" class="hover:text-brand-blue transition">Especialistas</a></li>
                    <li><a href="#" class="hover:text-brand-blue transition">Convenios</a></li>
                </ul>
            </div>

            <div class="col-span-1 md:col-span-2">
                <h4 class="font-bold text-sm mb-4 text-white">Contacto</h4>
                <div class="flex flex-col gap-4">
                     <div class="flex items-start gap-3 text-slate-300 text-xs font-light">
                        <svg class="w-4 h-4 text-brand-green mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Calle 15A # 103-20, Cons. 201<br>Edificio Parque 103, Ciudad Jardín, Cali.</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 text-brand-blue shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="text-sm font-bold text-white">+57 315 719 7886</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="border-t border-white/10 pt-6 text-center">
            <p class="text-[10px] text-slate-500 font-light">&copy; 2026 Odontología Ciudad Jardín.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;
            const slideInterval = 8000;

            function nextSlide() {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }

            setInterval(nextSlide, slideInterval);
        });
    </script>

</body>
</html>