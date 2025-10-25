<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Services\QuickBooksService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\DataService\DataService;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PurchaseOrdersExport;

class QuickBooksController extends Controller
{
    public function index(Request $request)
    {
        $connected = Session::has('access_token');
        $search = $request->input('search');

        $pos = PurchaseOrder::query()
            ->when($search, function ($query, $search) {
                $query->where('vendor_name', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('po_id', 'like', "%{$search}%");
            })
            ->orderBy('txn_date', 'desc')
            ->paginate(2)
            ->withQueryString(); // keeps search term in pagination links

        return view('purchase_orders', compact('pos', 'connected', 'search'));
    }

    public function connect()
    {
        $dataService = QuickBooksService::getDataService();
        $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
        $authUrl = $OAuth2LoginHelper->getAuthorizationCodeURL();
        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        $dataService = QuickBooksService::getDataService();
        $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();

        $accessTokenObj = $OAuth2LoginHelper->exchangeAuthorizationCodeForToken($request->code, $request->realmId);

        Session::put('access_token', $accessTokenObj->getAccessToken());
        Session::put('refresh_token', $accessTokenObj->getRefreshToken());
        Session::put('token_obj', serialize($accessTokenObj));
        Session::put('realmId', $request->realmId);

        $dataService->updateOAuth2Token($accessTokenObj);

        return redirect('/')->with('success', 'Connected to QuickBooks!');
    }

    public function fetch()
    {
        if (!Session::has('access_token')) {
            return back()->with('error', 'Not connected to QuickBooks.');
        }
        // dd(Session::all());

        $dataService = QuickBooksService::getDataService();
        $dataService->updateOAuth2Token(unserialize(Session::get('token_obj')));
        // dd($dataService);

        // $query = "SELECT Id, TxnDate, VendorRef, TotalAmt, POStatus FROM PurchaseOrder";
        $query = "SELECT * FROM PurchaseOrder";
        $purchaseOrders = $dataService->Query($query);

        if ($error = $dataService->getLastError()) {
            dd('QuickBooks API Error:', $error->getResponseBody());
        }

        if (empty($purchaseOrders)) {
            return back()->with('error', 'No Purchase Orders found or API error.');
        }
        // dd($purchaseOrders);

        foreach ($purchaseOrders as $po) {
            PurchaseOrder::updateOrCreate(
                ['po_id' => $po->Id],
                [
                    'txn_date' => $po->TxnDate ?? null,
                    'vendor_name' => $po->VendorRef ?? 'Unknown',
                    'total_amt' => $po->TotalAmt ?? 0,
                    'status' => $po->POStatus ?? null,
                ]
            );
        }

        return back()->with('success', 'Purchase Orders fetched successfully!');
    }

    public function export()
    {
        $count = PurchaseOrder::count();

        if ($count === 0) {
            return back()->with('error', 'No purchase orders to export.');
        }
        return Excel::download(new PurchaseOrdersExport, 'purchase_orders.csv');
    }
}
