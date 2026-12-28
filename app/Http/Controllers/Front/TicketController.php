<?php

namespace App\Http\Controllers\Front;


use App\Http\Controllers\Controller;
use App\Models\Possibilities\Ticket;
use App\Models\Possibilities\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $dataList=Ticket::with(['user','messages.user'])->where('user_id',\auth()->id())->orderBy('id','DESC');
        if (array_key_exists('string',$request->all()) && !empty($request['string']))
        {
            $dataList=$dataList->where('subject','like','%'.$request['string'].'%')
                ->orWhereHas('messages',function ($query) use($request){
                    $query->where('message','like','%'.$request['string'].'%');
                });
        }
        if (array_key_exists('filter',$request->all()) && $request['filter']=='deactive')
        {
            $dataList=$dataList->where('status','deactive');
        }
        $dataList=$dataList->paginate();
        $paginatedLinks = paginationLinks($dataList);
        return Inertia::render('FrontDashboard/Ticket',
            compact('dataList','paginatedLinks'));
    }
    public function submit(Request $request)
    {
        $request->validateWithBag('messageForm',[
            'ticket_id' => ['required','exists:tickets,id'],
            'message'   => ['required','string'],
            'file'      => ['nullable','mimes:jpeg,png,jpg,bmp,mp4,3gp,mkv,gif,zip,doc,docx,pdf']
        ],[],['message'=>'','department'=>'بخش','subject'=>'موضوع']);
        $user=Auth::user();
        $ticket=Ticket::find($request['id']);
        $ticket->is_read=false;
        $ticket->status=$user->role!='user'  ? 'admin_res' : 'user_res';
        $ticket->update();
        $file=null;
        if ($request->hasFile('file')){
            $file=self::upload($request['file'],'ticket_file',$request['id'],'ticket');
        }
        TicketMessage::create([
            'ticket_id'   => $request['id'],
            'message'     => $request['message'],
            'file'        => $file,
            'is_support'  => $user->role!='user' ? true : false,
            'user_id'     => $user->role!='user'  ? Auth::id() : null
        ]);
        session()->flash('success','پیام با موفقیت به پنل کاربری ارسال شد');
        return redirect()->route('user.ticket.list');
    }
    public function show($id)
    {
        $user=Auth::user();
        $messages=Ticket::with('messages.user')->where('id',$id)->first();
        if ($messages->is_read==0)
        {
            if (($messages->messages[0]->user_id!=$user->id && $user->role=='user' ) ||
                ($messages->messages[0]->user_id==null && $user->role!='user' ))
            {
                $messages->is_read=1;
                $messages->update();
            }
        }
        return Inertia::render('Dashboard/Tickets/Message',compact('messages'));

        if ( $user->user_role_id!=2 )
        {
            return Inertia::render('Dashboard/Tickets/Message',compact('messages'));
        }
        return Inertia::render('FrontDashboard/Ticket/Message',compact('messages'));
    }
    public function myTicketsForUser()
    {
        $dataList=Ticket::where('user_id',Auth::id())->orderBy('id','DESC')->paginate();
        $paginatedLinks = paginationLinks($dataList);
        return Inertia::render('FrontDashboard/Ticket/List',
            compact('dataList','paginatedLinks'));
    }

    public function create()
    {
//        return Inertia::render('FrontDashboard/Ticket/Create');
    }
    public function store(Request $request)
    {
//        dd($request->all());
        $request->validateWithBag('ticketForm',[
            'message'  => ['required','string'],
            'subject'  => ['required','min:6','max:150'],
            'priority'  => ['required',Rule::in(['medium','low','much'])],
            'department'  => ['required'],
            'file'     => ['nullable','mimes:jpeg,png,jpg,bmp,mp4,3gp,mkv,gif,zip,doc,docx,pdf']
        ],[],['message'=>'متن پیام','department'=>'بخش','subject'=>'موضوع']);
        $ticket=new Ticket($request->all());
        $ticket->user_id=Auth::id();
        $ticket->status='user_res';
        $ticket->save();
        $file=null;
        if ($request->hasFile('file')){
            $file=self::upload($request['file'],'ticket_file',$request['ticket_id'],'ticket');
        }
        TicketMessage::create([
            'ticket_id'  => $ticket->id,
            'message'    => $request['message'],
            'file'       => $file
        ]);
        session()->flash('success','درخواست شما با موفقیت ارسال شد، کارشناسان ما به زودی پاسخ شما را در همان تیکت اعلام خواهند کرد.');
        return redirect()->route('user.ticket.list');
    }
    public function changeTicketStatus(Request $request)
    {
        $ticket=Ticket::findOrFail($request['id']);
        $ticket->status='deactive';
        $ticket->update();
        return redirect()->back();
    }
}
