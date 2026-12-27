<x-layout>
    <main class="py-10 ">

        <section class="bg-white w-full max-w-105 mx-auto p-10 border-2">

            <h1 class="text-3xl font-bold">
                Registre-se
            </h1>

            <p>
                Preencha as informações para cadastrar os seus hábitos
            </p>

            <form action="{{ route('auth.register') }}" method="POST" class="flex flex-col">
                @csrf

                <div class="flex flex-col gap-2 mb-2">

                    <label for="name">Nome</label>

                    <input type="text" name="name" placeholder="Heder Souza"
                        class="bg-white p-2 border-2 @error('email') border-red-500 @enderror">

                    @error('name')
                        <p class="text-red-500 text-sm ">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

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

                <div class="flex flex-col gap-2 mb-4">

                    <label for="password_confirmation">Repita sua senha</label>

                    <input type="password" name="password_confirmation" placeholder="********"
                        class="bg-white p-2 border-2 @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-500 text-sm ">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <button type="submit" class="bg-white border-2 p-2">Cadastrar</button>

            </form>

            <div class="flex justify-center mt-5">
                <p class="font-medium">Já tem conta? <a href="{{ route('site.login') }}"
                        class="underline hover:opacity-50 transition">Faça login</a></p>
            </div>
        </section>
    </main>

</x-layout>
