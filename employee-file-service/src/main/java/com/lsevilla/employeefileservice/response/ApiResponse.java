package com.lsevilla.employeefileservice.response;

public class ApiResponse<T> {
    
    private String status;
    private int code;
    private String message;
    private T data;

    public ApiResponse(String status, int code, String message, T data) {
        this.status = status;
        this.code = code;
        this.message = message;
        this.data = data;
    }

    public String getStatus() {return status;}
    public int getCode() {return code;}
    public String getMessage() {return message;}
    public T getData() {return data;}
}
