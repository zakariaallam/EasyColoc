<?php

namespace App\Http\Controllers;

use App\Mail\InvitationMail;
use App\Models\Adhesion;
use App\Models\Colocation;
use App\Models\invitations;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvitationsController extends Controller
{
    
    public function index($token)
    {
        $invitation = invitations::where('token',$token)->firstOrFail();
        if(!$invitation){
         return back()->with('error','invitation fail');
      }
      $colocationName = $invitation->colocation->titel;
        return view('emails.invetation',compact('token','colocationName'));
    }

   
    public function sendInvitation(Request $request , $id)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        $user= User::where('email',$request->email)->first();

        $incolocation = false;
        if($user){
            $incolocation = Adhesion::where('user_id',$user->id??0)->whereNull('left_at')->exists();
        }

        if($incolocation){
            return back()->with('error','this email is alredy in colocation');
        }

        $token = Str::uuid();

        invitations::create([
            'colocation_id' => $id,
            'email' => $request->email,
            'token' => $token,
            'status' => 'panding'
        ]);

        Mail::to($request->email)->send(new InvitationMail($token));

        return back()->with('success','invetation envoivey !! code : '. $token);
    }

   public function Invitationaccept( $token){
      $invitation = invitations::where('token',$token)->firstOrFail();
      if(!$invitation){
         return back()->with('error','invitation fail');
      }

      if($invitation->email != Auth::user()->email){
         return back()->with('error','email invitation incorect');
      }

      $colocation = $invitation->colocation;

        Adhesion::create([
            'colocation_id' => $colocation->id,
            'user_id' => Auth::user()->id,
            'role' => 'member',
            'joined_at' => now()
        ]);

        return redirect()->route('colocation.show',$colocation);
   }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invitations $invitations)
    {
        //
    }
}
