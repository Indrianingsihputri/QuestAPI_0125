package com.example.pertemuan10.apiservice

import com.example.mydatasiswa.modeldata.DataSiswa
import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST

interface ServiceApiSiswa {
    @GET("bacateman.php")
    suspend fun getSiswa(): List<DataSiswa>

    @POST("insertTM.php")
    suspend fun postDataSiswa(@Body dataSiswa: DataSiswa): Response<Void>
}