<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function adminWitchen(): User
{
    return User::factory()->create(['role' => 'admin']);
}

it('menampilkan daftar kategori untuk admin', function () {
    Category::create(['nama_kategori' => 'Frozen Food']);

    $response = $this->actingAs(adminWitchen())->get(route('admin.categories.index'));

    $response->assertOk();
    $response->assertSee('Data Kategori');
    $response->assertSee('Frozen Food');
});

it('menampilkan daftar kategori tanpa tanggal untuk data lama', function () {
    $kategoriId = DB::table('categories')->insertGetId([
        'nama_kategori' => 'Roti',
    ]);

    $response = $this->actingAs(adminWitchen())->get(route('admin.categories.index'));

    $response->assertOk();
    $response->assertSee('Roti');
    $response->assertSee('-');
});

it('mencari kategori berdasarkan nama', function () {
    Category::create(['nama_kategori' => 'Kue']);
    Category::create(['nama_kategori' => 'Minuman']);

    $response = $this->actingAs(adminWitchen())
        ->get(route('admin.categories.index', ['search' => 'Kue']));

    $response->assertOk();
    $response->assertSee('Kue');
    $response->assertDontSee('Minuman');
});

it('menampilkan form tambah kategori', function () {
    $response = $this->actingAs(adminWitchen())->get(route('admin.categories.create'));

    $response->assertOk();
    $response->assertSee('Tambah Kategori');
});

it('menyimpan kategori baru', function () {
    $response = $this->actingAs(adminWitchen())
        ->post(route('admin.categories.store'), ['nama_kategori' => 'Roti & Bakery']);

    $response->assertRedirect(route('admin.categories.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('categories', ['nama_kategori' => 'Roti & Bakery']);
});

it('menolak nama kategori kosong', function () {
    $response = $this->actingAs(adminWitchen())
        ->post(route('admin.categories.store'), ['nama_kategori' => '']);

    $response->assertSessionHasErrors('nama_kategori');

    $this->assertDatabaseCount('categories', 0);
});

it('menolak nama kategori duplikat', function () {
    Category::create(['nama_kategori' => 'Kue']);

    $response = $this->actingAs(adminWitchen())
        ->post(route('admin.categories.store'), ['nama_kategori' => 'Kue']);

    $response->assertSessionHasErrors('nama_kategori');

    $this->assertDatabaseCount('categories', 1);
});

it('menampilkan form edit kategori', function () {
    $category = Category::create(['nama_kategori' => 'Kue Basah']);

    $response = $this->actingAs(adminWitchen())->get(route('admin.categories.edit', $category));

    $response->assertOk();
    $response->assertSee('Edit Kategori');
    $response->assertSee('Kue Basah');
});

it('memperbarui nama kategori', function () {
    $category = Category::create(['nama_kategori' => 'Kue']);

    $response = $this->actingAs(adminWitchen())
        ->put(route('admin.categories.update', $category), ['nama_kategori' => 'Kue Kering']);

    $response->assertRedirect(route('admin.categories.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'nama_kategori' => 'Kue Kering']);
});

it('menolak update dengan nama kategori milik kategori lain', function () {
    $category = Category::create(['nama_kategori' => 'Kue']);
    Category::create(['nama_kategori' => 'Minuman']);

    $response = $this->actingAs(adminWitchen())
        ->put(route('admin.categories.update', $category), ['nama_kategori' => 'Minuman']);

    $response->assertSessionHasErrors('nama_kategori');

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'nama_kategori' => 'Kue']);
});

it('menghapus kategori yang tidak memiliki produk', function () {
    $category = Category::create(['nama_kategori' => 'Camilan']);

    $response = $this->actingAs(adminWitchen())
        ->delete(route('admin.categories.destroy', $category));

    $response->assertRedirect(route('admin.categories.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('menolak menghapus kategori yang masih memiliki produk', function () {
    $category = Category::create(['nama_kategori' => 'Roti & Bakery']);

    Product::create([
        'category_id' => $category->id,
        'nama_produk' => 'Roti Tawar',
        'harga' => 18000,
        'stok' => 25,
    ]);

    $response = $this->actingAs(adminWitchen())
        ->delete(route('admin.categories.destroy', $category));

    $response->assertRedirect(route('admin.categories.index'));
    $response->assertSessionHas('error');

    $this->assertDatabaseHas('categories', ['id' => $category->id]);
    $this->assertDatabaseHas('products', ['nama_produk' => 'Roti Tawar']);
});

it('menolak akses kelola kategori oleh pelanggan', function () {
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);
    $category = Category::create(['nama_kategori' => 'Kue']);

    $this->actingAs($pelanggan)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($pelanggan)->get(route('admin.categories.create'))->assertForbidden();
    $this->actingAs($pelanggan)->get(route('admin.categories.edit', $category))->assertForbidden();

    $this->actingAs($pelanggan)
        ->post(route('admin.categories.store'), ['nama_kategori' => 'Minuman'])
        ->assertForbidden();

    $this->actingAs($pelanggan)
        ->put(route('admin.categories.update', $category), ['nama_kategori' => 'Minuman'])
        ->assertForbidden();

    $this->actingAs($pelanggan)
        ->delete(route('admin.categories.destroy', $category))
        ->assertForbidden();

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'nama_kategori' => 'Kue']);
});
