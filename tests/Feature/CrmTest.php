<?php

namespace Tests\Feature;

use App\Models\{User,Contact,Group};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CrmTest extends TestCase
{
    use RefreshDatabase;

    public function test_contacts_and_groups_are_private(): void
    {
        [$a,$b]=User::factory()->count(2)->create();
        $this->get('/contacts')->assertRedirect('/login');
        $this->actingAs($a)->post('/groups',['name'=>'Clients'])->assertRedirect();
        $group=Group::sole();
        $data=['name'=>'Test Person','email'=>'someone@example.com'];
        $this->post('/contacts',$data+['group_id'=>$group->id])->assertRedirect();
        $contact=Contact::sole();
        $this->assertSame($group->id,$contact->group_id);
        $url='/contacts/'.$contact->id;
        $this->post($url.'/notes',['kind'=>'Message','body'=>'Dossier envoyé'])->assertRedirect();
        $this->get($url)->assertOk()->assertSee('Dossier envoyé');
        $this->get($url.'/edit')->assertOk()->assertSee('Clients');
        $this->post($url.'/favorite')->assertRedirect();
        $this->get('/contacts?favorite=1')->assertOk()->assertSee('Test Person');
        $this->actingAs($b)->get('/contacts?search=example')->assertDontSee('Test Person');
        $this->get($url)->assertNotFound();
        $this->delete($url)->assertNotFound();
        $this->post($url.'/notes',[])->assertNotFound();
        $this->delete('/groups/'.$group->id)->assertNotFound();
        $this->post('/contacts',$data+['group_id'=>$group->id])->assertSessionHasErrors('group_id');
        $this->post('/contacts',$data)->assertRedirect();
        $this->actingAs($a)->delete('/groups/'.$group->id)->assertRedirect();
        $this->assertNull($contact->refresh()->group_id);
        $this->assertDatabaseCount('contacts',2);
    }

    public function test_import_is_atomic_and_export_escapes_spreadsheet_formulas(): void
    {
        $this->actingAs(User::factory()->create());
        $csv="name;email;phone;company;group\n=1+2;a@example.com;;Atlas;Test\n";
        $file=fn($content)=>UploadedFile::fake()->createWithContent('contacts.csv',$content);
        $this->post('/import',['file'=>$file($csv."Fake;invalid;;;Test\n")])->assertSessionHasErrors();
        $this->assertDatabaseCount('contacts',0);
        $this->post('/import',['file'=>$file($csv)])->assertRedirect('/contacts');
        $this->post('/import',['file'=>$file($csv)])->assertRedirect('/contacts');
        $this->assertDatabaseCount('contacts',1);
        $this->assertStringContainsString("'=1+2",$this->get('/export')->streamedContent());
    }

    public function test_demo_rejects_writes(): void
    {
        config(['database.connections.demo.database'=>':memory:','mercury.demo'=>true]);
        \Illuminate\Support\Facades\DB::setDefaultConnection('demo');
        try {
            $this->artisan('migrate',['--database'=>'demo','--force'=>true])->assertSuccessful();
            $this->seed(\Database\Seeders\DemoSeeder::class);
            $this->post('/demo')->assertRedirect('/dashboard');
            $this->get('/contacts')->assertOk();
            $this->post('/contacts')->assertForbidden();
            $this->post('/import')->assertForbidden();
            $this->assertSame(16,Contact::count());
        } finally {
            \Illuminate\Support\Facades\DB::setDefaultConnection('sqlite');
        }
    }
}
