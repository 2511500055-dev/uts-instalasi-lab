package com.uaspdcs.instalasilab.model

import com.google.gson.annotations.SerializedName;

data class InstalasiResponse(
    @SerializedName("status")
    val status: Boolean,

    @SerializedName("message")
    val message: String,

    @SerializedName("data")
    val data: List<Instalasi>


)

data class Instalasi(
    @SerializedName("id")
    val id: String,

    @SerializedName("nama_Instalasi")
    val nama: String,

    @SerializedName("nim")
    val nim: String,

    @SerializedName("prodi")
    val jurusan: String


)

data class InstalasiDetailResponse(
    @SerializedName("status")
    val status: Boolean,

    @SerializedName("message")
    val message: String? = null,

    @SerializedName("data")
    val data: Instalasi? = null
)

data class InstalasiPostResponse(
    @SerializedName("status")
    val status: Boolean,

    @SerializedName("message")
    val message: String? = null,

    @SerializedName("data")
    val data: PostId? = null
)

data class PostId(
    @SerializedName("id")
    val id: String? = null
)