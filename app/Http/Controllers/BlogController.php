<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    //direct blog list page
    public function list(){
        $blogs = Blog::select('id','title','description','image','owner_name','created_at')
                    ->when(request('searchKey'),function($query){
                        $query->orWhere('title','like','%'.request('searchKey').'%');
                        $query->orWhere('description','like','%'.request('searchKey').'%');
                        $query->orWhere('owner_name','like','%'.request('searchKey').'%');

                        // $query->whereAny(['title','description','owner_name','like','%'.request('searchKey').'%']);
                    })
                    ->orderBy('created_at','desc')
                    ->paginate(3);
        return view('blog.list',compact('blogs'));
    }

       //details blog
    public function details($id){
        $blog = Blog::findOrFail($id);
        return view('blog.details',compact('blog'));
    }


    //create blogs
    public function create(Request $request){
         $this->checkValidation($request, 'create');

          $data = $this->getBlogData($request);

          if($request->hasFile('image')){
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();

            $request->file("image")->move(public_path().'/blogImages', $fileName);
            $data['image'] = $fileName;
          }

          Blog::create($data);

          Alert::success('Success Title', 'Blog Created Successfully......');


          return back();
    }

    //delete blog
    public function delete($id){
        // Blog::where('id',$id)->delete();
        // Blog::find($id)->delete();

        $oldImage = Blog::where('id',$id)->value('image');

        if(file_exists(public_path('blogImages/'.$oldImage))){
            unlink(public_path('blogImages/'.$oldImage));
        }

         Blog::where('id',$id)->delete();

        //    Alert::success('Success Title', 'Blog Deleted Successfully......');

           return back();

        //dd($oldImage);

        // $oldImage = Blog::select('image')->where('id',$id)->get();
        // dd($oldImage->toArray());
        // $oldImage = $oldImage[0]['image'];
    }

    //edit blog
    public function edit($id){
        $blog = Blog::where('id',$id)->first();
        return view('blog.edit',compact('blog'));
    }

    //update blog
    public function update($id,Request $request){
        $request['id'] = $id;
       $this->checkValidation($request, 'update', $id);

        $data = $this->getBlogData($request);

        if($request->hasFile('image')){
            $oldImage = $request->oldImage;

            if(file_exists(public_path('blogImages/'.$oldImage))){
                unlink(public_path('blogImages/'.$oldImage));
            }

            $fileName = uniqid() . $request->file('image')->getClientOriginalName();

            $request->file('image')->move(public_path().'/blogImages',$fileName);
            $data['image'] = $fileName;
        }

        Blog::where('id',$id)->update($data);
        Alert::success('Success Title', 'Blog Updated Successfully......');

        return to_route('blog.list');

    }



    //request blog data
    private function getBlogData($request){
        return [
            'title' => $request->title,
            'description' => $request->description,
            'owner_name' => $request->ownerName
        ];
    }

    //check validation
    private function checkValidation($request,$action,$id = null){
        $rules = [
        'title' => [
            'required',
            'min:5',
            'max:199',
        ],
        'description' => 'required|min:5|max:4294967294',
        'ownerName' => 'min:5|max:49',
    ];

        if ($action === 'create') {
        $rules['title'][] = Rule::unique('blogs', 'title');
    } else {
        $rules['title'][] = Rule::unique('blogs', 'title')->ignore($id);
    }

        $rules['image'] = $action == 'create' ? 'required|file|mimes:jpeg,jpg,svg,webp,png,gif' : 'file|mimes:jpeg,jpg,svg,webp,png,gif' ;

        $message = [
            'title.required' => 'ဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'description.required' => 'ဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'image.required' => 'ဖြည့်စွက်ရန် လိုအပ်ပါသည်။',
            'title.min' => 'အနည်းဆုံးစာလုံး ၅ လုံးလိုအပ်ပါသည်။'
        ];

        $request->validate($rules,$message);

    }


}
