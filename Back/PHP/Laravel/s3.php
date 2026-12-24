<?php

// Run: composer require league/flysystem-aws-s3-v3


// file .env

// put secret key and access key (both are from user of IAM AWS), region of bucket, name of bucket
// AWS_ACCESS_KEY_ID=SUA_ACCESS_KEY
// AWS_SECRET_ACCESS_KEY=SUA_SECRET_KEY
// AWS_DEFAULT_REGION=us-west-2
// AWS_BUCKET=nome-do-bucket

// view calling controller sending file to save in bucket

public function caixaDocumentos(Request $request)
    {
        if ($request->method() == 'POST' && $request->hasfile('image')) {
            $path = $request->file('image')->store('images', 's3');
            Storage::disk('s3')->setVisibility($path, 'public');

            $data = [
                'image_name' => basename($path),
                'image_path' => Storage::disk('s3')->url($path),
            ];

            $caixaDocumento = CaixaDocumento::create($data);

            return back()->with('success','Image Uploaded successfully');
        }

        $caixaDocumentos = CaixaDocumento::all();

        return view('personalizacoes.caixa', compact('caixaDocumentos'));
    }
