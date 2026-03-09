<?php
class NewsController extends Controller {
    public function index() {
        $dbNews = $this->model("News");
        $NewsLatest = $dbNews->getNewsLatest();
        $News = $dbNews->getAllNews();
        $this->view("layouts/client","client/tintuc/news",["News" => $News, "NewsLatest" => $NewsLatest]);
    }  

    public function detail($slug, $id) {
        $dbNews = $this->model("News");
        $news = $dbNews->getNewsById($id[0]);
        $NewsLatest = $dbNews->getNewsLatest();

        if (!$news) {
            $this->view("layouts/client","client/home/error-404",[]);
        }

        $relatedNews = $dbNews->getRelatedNews(
            $news['category_id'],   
            $news['id']                  
        );

        $this->view("layouts/client","client/tintuc/detail",[
            "news" => $news,
            "NewsLatest" => $NewsLatest,
            "relatedNews" => $relatedNews
        ]);
    }

}