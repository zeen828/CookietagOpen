@extends('openai.html.layout')

@section('title', $title)

@section('container')

@endsection

@section('footer-javascript')
        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
        </script>
@endsection
