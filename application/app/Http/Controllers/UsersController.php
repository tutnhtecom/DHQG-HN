<?php

/** --------------------------------------------------------------------------------
 * This controller manages all the business logic for contacts
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\Contacts\CreateResponse;
use App\Http\Responses\Contacts\DestroyResponse;
use App\Http\Responses\Contacts\EditResponse;
use App\Http\Responses\Contacts\IndexResponse;
use App\Http\Responses\Contacts\ShowResponse;
use App\Http\Responses\Contacts\StoreResponse;
use App\Http\Responses\Contacts\UpdateResponse;
use App\Repositories\ClientRepository;
use App\Services\Users\UsersInteface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Validator;

class UsersController extends Controller {
    protected $users_interface;
    public function __construct(
        UsersInteface $users_interface
    ) 
    {        
        parent::__construct();        
        //authenticated
        // $this->middleware('auth');        

        $this->middleware('contactsMiddlewareIndex')->only(['index','update','store' ]);

        // $this->middleware('contactsMiddlewareShow')->only(['show']);

        // $this->middleware('contactsMiddlewareCreate')->only(['create', 'store']);

        // $this->middleware('contactsMiddlewareEdit')->only(['edit','update']);

        // $this->middleware('contactsMiddlewareDestroy')->only(['destroy']);

        $this->users_interface = $users_interface;
    }
    public function index() {
        $payload = $this->users_interface->index();        
        return new IndexResponse($payload);
    }
    public function show($id) {        
        $payload = $this->users_interface->show($id);        
        return new ShowResponse($payload);
    }
    public function create() {
        $payload = $this->users_interface->create();          
        return new CreateResponse($payload);
    }    
    public function store(Request $request) {

        $params = $request->all();
        $payload = $this->users_interface->store($params);        
        return new StoreResponse($payload);
    }
    public function edit($id) {        
        $payload = $this->users_interface->edit($id);        
        return new EditResponse($payload);
    }
    public function update(Request $request, $id) {
        $params = $request->all();
        $payload = $this->users_interface->update($params, $id);        
        return new UpdateResponse($payload);
    }
    public function destroy($id) {
        $payload = $this->users_interface->delete($id);        
        return new DestroyResponse($payload);
    }    
    // public function updatePreferences() {

    //     $this->userrepo->updatePreferences(auth()->id());

    // }
    public function upload_file(){        
        return $this->users_interface->upload_file();        
    }
}
