<x-layout>
    <main class="py-10 ">

        <section class="bg-white w-full max-w-105 mx-auto p-10 border-2">

            <h1 class="text-3xl font-bold">
                Faça login
            </h1>

            <p>
                Insira seus dados para acessar
            </p>

            <form action="/login" method="POST" class="flex flex-col">
                @csrf

                <div class="flex flex-col gap-2 mb-2">

                    <label for="email">Email</label>
                    <input type="email" name="email" placeholder="your@gmail.com"
                        class="bg-white p-2 border-2 @error('email') border-red-500 @enderror">

                    @error('email')
                        <p class="text-red-500 text-sm ">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                <div class="flex flex-col gap-2 mb-4">

                    <label for="password">Senha</label>

                    <input type="password" name="password" placeholder="********"
                        class="bg-white p-2 border-2 @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-500 text-sm ">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <button type="submit" class="bg-white border-2 p-2">Entrar</button>

            </form>

            <div class="flex justify-center mt-5">
                <p class="font-medium">Ainda não tem conta? <a href="{{ route('site.cadastro') }}" class="underline hover:opacity-50 transition">Registre-se</a></p>
            </div>

        </section>
    </main>

</x-layout>
