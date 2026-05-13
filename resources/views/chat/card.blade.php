 

@if(isset($allchats) && !empty($allchats) && $allchats->count()>0)
  <!-- Question box -->
  <div class="card">
  @foreach($allchats as $allchat)
    @if($allchat->previous_id > 0 )
    <a onclick="prevdata({{$allchat->previous_id}})" href="javascript::void(0)">  Previous question</a>
    @endif

    <label for="{{$allchat->name}}">{{$allchat->question}}</label>
    
    @if($allchat->question_type=="single_select")
      @if($allchat->answer =='country_list')
      <select id="{{$allchat->name}}" name="{{$allchat->name}}" >
        <option  value=''> Select Country</option>
        @foreach($countries as $country)
          <option value="{{$country->name}}" >{{$country->name}}</option>
        @endforeach
      </select>
      <button class="next-btn" onclick="nextdata({{$allchat->id}},'country_list','{{$allchat->name}}')">Next</button>
  
      @elseif($allchat->answer =='age')
      <select id="{{$allchat->name}}" name="{{$allchat->name}}" onchange="nextdata({{$allchat->id}},this.value,'{{$allchat->name}}')">
        <option value=''>Select Age</option>
        @php for($i=13;$i<100;$i++){ @endphp
          <option value="{{$i}}">{{$i}}</option>
        @php }
        @endphp
      </select>

      @else
      <select id="{{$allchat->name}}" name="{{$allchat->name}}" onchange='nextdata({{$allchat->id}},this.value,'{{$allchat->name}}')'>
        <option value=''>Select Age</option>
        @php $answers = explode(',', $allchat->answer);  @endphp
        @foreach($answers as $answer)
          <option value="{{$answer}}">{{$answer}}</option>
        @endforeach
      </select>
      @endif


    @endif
    
    @if($allchat->question_type == "radio")
        @php $answers = explode(',', $allchat->answer);  @endphp
        @foreach($answers as $answer)
        <label class="nextradiobutton"  onclick="nextdata({{$allchat->id}},'{{$answer}}','{{$allchat->name}}')">
          <input style="display: none;" type="radio" name="{{$allchat->name}}" value="{{$answer}}">{{$answer}}</label>
        @endforeach
    @endif


    @if($allchat->question_type=="multi_select")
      @php $answers = explode(',', $allchat->answer);  @endphp
      @foreach($answers as $i=>$answer)      
      <label for="checkbox{{$i}}"  style="font-weight: 400; display: flex; align-items: center; gap: 8px;"><input type="checkbox" style="height:22px; width:25px"; id="checkbox{{$i}}" name="{{$allchat->name}}" class="{{$allchat->name}}" value="{{$answer}}"><span> &emsp; {{$answer}} </span></label>
      @endforeach

      <button class="next-btn" onclick="nextdata({{$allchat->id}},'{{$allchat->name}}','{{$allchat->name}}')">Next</button>
    @endif
    @if($allchat->note_messege)
      <div class="messegedata p-4 md:px-6 md:py-4 row"><div class="col-sm-1"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="40" height="40" viewBox="0 0 50 50" style="fill:#2e863e;">
      <path d="M 25 2 C 12.309295 2 2 12.309295 2 25 C 2 37.690705 12.309295 48 25 48 C 37.690705 48 48 37.690705 48 25 C 48 12.309295 37.690705 2 25 2 z M 25 4 C 36.609824 4 46 13.390176 46 25 C 46 36.609824 36.609824 46 25 46 C 13.390176 46 4 36.609824 4 25 C 4 13.390176 13.390176 4 25 4 z M 25 11 A 3 3 0 0 0 22 14 A 3 3 0 0 0 25 17 A 3 3 0 0 0 28 14 A 3 3 0 0 0 25 11 z M 21 21 L 21 23 L 22 23 L 23 23 L 23 36 L 22 36 L 21 36 L 21 38 L 22 38 L 23 38 L 27 38 L 28 38 L 29 38 L 29 36 L 28 36 L 27 36 L 27 21 L 26 21 L 22 21 L 21 21 z"></path>
      </svg></div><div class="col-sm-11"> {{$allchat->note_messege}} </div> </div>
    @endif
  @endforeach
  </div>
@else
  <div class="card">
    @if($previd > 3 )
          <a onclick="prevdata({{$previd??1}})" href="javascript::void(0)">  Previous question</a>
    @endif
  <label >THANK YOU</label>
  </div>
@endif

