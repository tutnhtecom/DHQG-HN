<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [store] process for the projects
 * controller
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\ProjectOwner;
use Illuminate\Contracts\Support\Responsable;

class BankTreasuryResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }
  
    public function toResponse($request) {        
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        $payload = $this->payload;

        //get users homepage
        $role_homepage = auth()->user()->role->role_homepage;

        switch ($role_homepage) {
        case 'dashboard':
            return view('pages/project_owner/index', compact('page', 'payload'));
        default:
            return redirect("/$role_homepage");
        }
    }

}