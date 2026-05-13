<?php

namespace App\Traits;

use App\Models\ChatMesseges;

trait ChatMessegesTrait
{
    
    protected function getMesseges($where=[],$reqvalue=null){
        if(empty($where)){
            $allchats = ChatMesseges::where(['question_type'=>'main'])->get();
        }else{
          //  $reqvalue;
            $allchats = ChatMesseges::where($where)->get();
             $count =  $allchats->count();
     
            $matchedRow = null;
            $isfound = false;
            $equal = [];
            $not_equal = [];
            if($reqvalue && $count > 1){
                foreach ($allchats as $index => $row) {
                    $chatcontent = strtolower($row->condition_answer??'');
                    preg_match_all('/==\s*(.+)$/', $chatcontent, $matches_equal);   
                    
                    if (!empty($matches_equal[1])) {
                        $equal = array_merge($equal, $matches_equal[1]);
                        if(in_array(trim(strtolower($reqvalue)), $equal)){
                            $matchedRow = $index;
                            $isfound = true;
                            break;
                        }
                    }   
                }


                if($isfound){ 
                    foreach ($allchats as $index => $row) {
                        
                        if ($index != $matchedRow) {
                            unset($allchats[$index]);
                        }
                    }
                }else{
                    foreach ($allchats as $index => $row) {
                        if ( $row->condition_answer != '' || $row->condition_answer != null) {
                            unset($allchats[$index]);
                        }
                    }
                }
            }  
            
        }

        return $allchats;
    }


    protected function updated_view($where,$previd){
        if (empty($where)) {
            $allchats = ChatMesseges::where('question_type', 'main')
                ->get();
        } else {
            $allchats = ChatMesseges::where($where)
                ->get();
        }

        $allchats = $this->buildTree($allchats->toArray());
        return $allchats;

    } 


    protected function saveMesseges($data){
  
        $allchats = ChatMesseges::create($data);
        return $allchats;
    }


    protected function copypreviousMessege($id,$previousid){
        $data = $this->getMessegesSingle($id);
        $newdata = [];
        if($data){
            $newdata['question'] = $data->question ; 
            $newdata['question_type'] = $data->question_type ;
            $newdata['previous_id'] = $previousid ;
            $newdata['main_id'] = 2;
            $newdata['answer'] = $data->answer ;
            $newdata['note_messege'] = $data->note_messege ;
            $newdata['status'] = $data->status ;
            $newdata['name'] = $data->name ;
            $newdata['condition_answer'] = $data->condition_answer ;
            
            $this->saveMesseges($newdata);

        }

        return true;

    }

    protected function updateMesseges($id,$data){

        $allchats = ChatMesseges::where('id',$id)->update($data);
        return $allchats;
    }

    protected function getMessegesSingle($id){
        $allchats = ChatMesseges::where(['id'=>$id])->first();
        return $allchats;
    }

    protected function getMessegestypeId($where){
        $allchats = ChatMesseges::select('id')->where($where)->first();
        return $allchats;
    }

    protected function buildTree($elements, $parentId = 0) {
        $branch = [];
        
        foreach ($elements as $element) {
            if (($element['previous_id'] ?? 0) == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                $branch[] = [
                    'id' => $element['id'],
                    'label' => ucfirst(str_replace('-',' ',$element['name'])),
                    'question_type' => $element['question_type'],
                    'answer' => $element['answer'],
                    'children' => $children,
                    'question' => $element['question'],
                    'previous_id' => $element['previous_id'],
                    'main_id' => $element['main_id'], 
                    'condition_answer' => $element['condition_answer'],
                    'note_messege'=> $element['note_messege']
                ];
            }
        }
        return $branch;
    }
    

}
