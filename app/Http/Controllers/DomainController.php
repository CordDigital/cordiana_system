<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Carbon\Carbon;
use Google\Service\ServiceControl\Auth;
use Illuminate\Http\Request;
use App\Models\DomainsServer;

class DomainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $domains_servers = DomainsServer::all();
        return view('domains.list', compact('domains_servers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clients = User::where('type', 'client')->get();
        return view('domains.create', compact('clients'));
    }

    public function store(Request $request)
    {


        $request->validate([
            'name' => 'required|unique:domains_servers',
            'start_date' => 'nullable|date',
            'expiration_date' => 'nullable|date',
            'domain_ownership' => 'nullable|string',
            'domain_amount' => 'nullable|numeric',
            'phone' => 'nullable|string',
            'client_name' => 'nullable|string',
            'server_ownership' => 'nullable|string',
            'server_expiration' => 'nullable|date',
            'server_amount' => 'nullable|numeric',
        ]);

        DomainsServer::create($request->all());
        return redirect()->route('domains.index')->with('success', 'Domain saved successfully.');
    }

    public function show(DomainsServer $domain)
    {
        $notifications = Notification::where('data', 'like', '%'.$domain->name.'%')
            ->where('notifiable_id', auth()->user()->id)
            ->where('is_read', 0)
            ->get();
        if($notifications->count() > 0) {
            foreach ($notifications as $notification) {
                $notification->update(['is_read' => 1, 'read_at' => now()]);
            }
        }
        return view('domains.show', compact('domain'));
    }

    public function edit(DomainsServer $domain)
    {

        $clients = User::where('type', 'client')->get();
        return view('domains.edit', compact('domain','clients'));
    }

    public function update(Request $request, DomainsServer $domain)
    {
        $request->validate([
            'name' => 'required|unique:domains_servers,name,' . $domain->id,
            'start_date' => 'nullable|date',
            'expiration_date' => 'nullable|date',
            'domain_ownership' => 'nullable|string',
            'domain_amount' => 'nullable|numeric',
            'server_ownership' => 'nullable|string',
            'server_expiration' => 'nullable|date',
            'server_amount' => 'nullable|numeric',
        ]);

        $domain->update($request->all());
        return redirect()->route('domains.index')->with('success', 'Domain updated successfully.');
    }

    public function destroy(DomainsServer $domain)
    {
        $domain->delete();
        return redirect()->route('domains.index')->with('success', 'Domain deleted successfully.');
    }

    public function renew(Request $request, $id)
    {
        $request->validate([
            'renewal_period' => 'nullable|integer|min:1'
        ]);

        $domain = DomainsServer::findOrFail($id);
        if ($request->renewal_period) {
            $domain->expiration_date = Carbon::parse($domain->expiration_date)->addMonths($request->renewal_period);
        }
        else {
            $domain->expiration_date = Carbon::parse($domain->expiration_date)->addYear();
        }
        $domain->save();

        return redirect()->route('domains.show', $domain->id)->with('success', 'Domain renewed successfully!');
    }

    public function renewServer(Request $request, $id)
    {
        $request->validate([
            'renewal_period' => 'nullable|integer|min:1'
        ]);

        $domain = DomainsServer::findOrFail($id);
        if ($request->renewal_period) {
            $domain->server_expiration = Carbon::parse($domain->server_expiration)->addMonths($request->renewal_period);
        }
        else {
            $domain->server_expiration = Carbon::parse($domain->server_expiration)->addYear();
        }
        $domain->save();

        return redirect()->route('domains.show', $domain->id)->with('success', 'Server renewed successfully!');
    }
}
