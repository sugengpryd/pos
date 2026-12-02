<div class="py-4">
            <h3 class="text-center bold text-lg">Register New User</h3>

    <div class= "w-full flex flex-row justify-center item-center">




        <div class=" bg-white max-w-[400px] flex flex-col-1 gap-6 p-4 mt-8 justify-center items-center outline-2 rounded-lg">
            <form wire:submit.prevent="save" enctype="multipart/form-data">
                <div class="w-full gap-8 py-4">
                <div><label class="w-16 py-2">Nama</label></div>
                <input
                    id="name" class="rounded" type="text"
                    class="w-full text-sm
                     rounded-xl p-2"
                >
                </input>
                </div>

                <div class="w-full gap-8 py-4">
                <div><label class="w-16 py-2">Email</label></div>
                <input
                    id="name" class="rounded" type="text"
                    class="w-full text-sm
                     rounded-xl p-2"
                >
                </input>
                </div>

                <div class="w-full gap-8 py-4">
                <div><label class="w-16 py-2">Password</label></div>
                <input
                     id="name" class="rounded" type="text"
                    class="w-full text-sm
                     rounded-xl p-2"
                >
                </input>
                </div>

                <div class="w-full gap-8 py-4">
                <div><label class="w-16 py-2">Retype Password</label></div>
                <input
                    id="name" class="rounded" type="password"
                    class="w-full text-sm
                        rounded-xl p-2"
                >
                </input>
                </div>
                <div>
                <button
                    wire:click="btnExit"
                    class="py-2 px-4 bg-red-400 rounded-lg"
                >Exit
                </button>

                <button
                class=" py-2 px-4 bg-blue-400 rounded-lg"> Register</button>
                </div>
            </form>
        </div>

    </div>

</div>
